<?php

namespace Database\Seeders;

use App\Models\{Category, Order, Product};
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::firstOrCreate(['name' => 'Beverages']);

        // name, sku, price, stock
        $rows = [
            ['Iced Coffee',   'SKU-0001', 85,  120],
            ['Milk Tea',      'SKU-0002', 95,  6],
            ['Green Tea',     'SKU-0003', 75,  85],
            ['Orange Juice',  'SKU-0004', 65,  0],
            ['Bottled Water', 'SKU-0005', 25,  4],
            ['Soda Can',      'SKU-0006', 45,  64],
        ];

        $products = collect($rows)->map(fn ($r) => Product::firstOrCreate(
            ['sku' => $r[1]],
            ['name' => $r[0], 'category_id' => $cat->id, 'price' => $r[2], 'cost' => $r[2] * 0.6,
             'stock' => $r[3], 'reorder_level' => 10, 'is_active' => true]
        ));

        if (Order::count() > 0) return;   // never mix fake data with real orders

        $names    = ['Maria Santos', 'Juan Dela Cruz', 'Ana Reyes', 'Pedro Cruz', 'Liza Garcia'];
        $statuses = ['completed', 'completed', 'completed', 'completed', 'new', 'preparing', 'cancelled'];
        $payments = ['ewallet', 'card', 'pay_at_pickup'];

        for ($i = 1; $i <= 30; $i++) {
            $date = now()->subDays(rand(0, 13))->setTime(rand(8, 20), rand(0, 59));

            $lines = [];
            $subtotal = 0;
            foreach ($products->random(rand(1, 3)) as $p) {
                $qty = rand(1, 4);
                $line = $p->price * $qty;
                $subtotal += $line;
                $lines[] = ['product_id' => $p->id, 'product_name' => $p->name,
                            'unit_price' => $p->price, 'quantity' => $qty, 'line_total' => $line];
            }

            $tax  = round($subtotal * config('lazara.tax_rate'), 2);
            $name = $names[array_rand($names)];

            $order = new Order([
                'order_number'   => str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_name'  => $name,
                'customer_phone' => '0917' . rand(1000000, 9999999),
                'customer_email' => strtolower(str_replace(' ', '.', $name)) . '@example.com',
                'payment_method' => $payments[array_rand($payments)],
                'status'         => $statuses[array_rand($statuses)],
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $subtotal + $tax,
            ]);
            $order->created_at = $date;
            $order->updated_at = $date;
            $order->save();

            $order->items()->createMany($lines);
        }
    }
}