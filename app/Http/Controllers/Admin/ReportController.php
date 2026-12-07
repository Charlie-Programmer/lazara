<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, OrderItem};
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);

        $sales = Order::completed()->whereBetween('created_at', [$from, $to]);
        $total = (clone $sales)->sum('total');
        $count = (clone $sales)->count();

        $itemsQuery = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$from, $to]);

        $itemsSold = (clone $itemsQuery)->sum('order_items.quantity');

        $top = (clone $itemsQuery)
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as sold, SUM(order_items.line_total) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        $period = in_array($request->period, ['daily', 'weekly', 'monthly']) ? $request->period : 'daily';

        return view('admin.reports', [
            'from'      => $from,
            'to'        => $to,
            'total'     => $total,
            'count'     => $count,
            'itemsSold' => $itemsSold,
            'avg'       => $count > 0 ? $total / $count : 0,
            'top'       => $top,
            'period'    => $period,
            'chart'     => $this->chart($period),
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => ['nullable', 'in:csv'],
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        [$from, $to] = $this->range($request);

        $rows = Order::completed()
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders, SUM(total) as sales')
            ->groupBy('day')->orderBy('day')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Date', 'Transactions', 'Sales']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->day, $r->orders, $r->sales]);
            }
            fclose($out);
        }, 'sales-report-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }

    private function range(Request $request): array
    {
        $from = Carbon::parse($request->input('from', now()->subDays(29)->toDateString()))->startOfDay();
        $to   = Carbon::parse($request->input('to', now()->toDateString()))->endOfDay();

        return [$from, $to];
    }

    // Daily = last 7 days, Weekly = last 8 weeks, Monthly = last 6 months
    private function chart(string $period): array
    {
        $buckets = collect();

        if ($period === 'weekly') {
            for ($i = 7; $i >= 0; $i--) {
                $s = now()->startOfWeek()->subWeeks($i);
                $buckets->push(['label' => $s->format('M j'), 'from' => $s, 'to' => $s->copy()->endOfWeek()]);
            }
        } elseif ($period === 'monthly') {
            for ($i = 5; $i >= 0; $i--) {
                $s = now()->startOfMonth()->subMonths($i);
                $buckets->push(['label' => $s->format('M'), 'from' => $s, 'to' => $s->copy()->endOfMonth()]);
            }
        } else {
            $monday = now()->startOfWeek();
            for ($i = 0; $i < 7; $i++) {
                $s = $monday->copy()->addDays($i);
                $buckets->push(['label' => $s->format('D'), 'from' => $s, 'to' => $s->copy()->endOfDay()]);
            }
        }

        $orders = Order::completed()
            ->where('created_at', '>=', $buckets->first()['from'])
            ->get(['created_at', 'total']);

        return $buckets->map(fn ($b) => [
            'label' => $b['label'],
            'total' => (float) $orders->filter(fn ($o) => $o->created_at->between($b['from'], $b['to']))->sum('total'),
        ])->all();
    }
}