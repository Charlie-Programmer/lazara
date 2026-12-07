<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    private function filtered(Request $request)
    {
        return Order::with('items')
            ->when($request->search, function ($q, $s) {
                $s = ltrim($s, '#');
                $q->where(fn ($q) => $q->where('order_number', 'like', "%{$s}%")
                                       ->orWhere('customer_name', 'like', "%{$s}%"));
            })
            ->when($request->payment, fn ($q, $p) => $q->where('payment_method', $p))
            ->when($request->from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.transactions', [
            'orders' => $this->filtered($request)->paginate(6)->withQueryString(),
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => ['nullable', 'in:csv'],
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $orders = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // lets Excel read the file as UTF-8
            fputcsv($out, ['Order #', 'Date', 'Customer', 'Email', 'Phone', 'Items', 'Payment', 'Subtotal', 'Tax', 'Total', 'Status']);

            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number, $o->created_at->format('Y-m-d H:i'), $o->customer_name,
                    $o->customer_email, $o->customer_phone, $o->items->count(), $o->payment_label,
                    $o->subtotal, $o->tax, $o->total, ucfirst($o->status),
                ]);
            }
            fclose($out);
        }, 'transactions-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }
}