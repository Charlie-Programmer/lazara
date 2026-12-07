<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt #{{ $order->order_number }} - {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 13px; color: #111; background: #eee; margin: 0; padding: 24px; }
        .receipt { width: 320px; max-width: 100%; margin: 0 auto; background: #fff; padding: 20px; }
        .center { text-align: center; }
        .brand { font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        .muted { color: #666; font-size: 11px; }
        hr { border: 0; border-top: 1px dashed #999; margin: 12px 0; }
        .row { display: flex; justify-content: space-between; gap: 8px; margin: 3px 0; }
        .item-name { font-weight: bold; }
        .total { font-size: 16px; font-weight: bold; }
        .actions { width: 320px; max-width: 100%; margin: 16px auto 0; display: flex; gap: 8px; }
        .actions button, .actions a {
            flex: 1; text-align: center; padding: 10px; border-radius: 8px; font: 600 13px sans-serif;
            cursor: pointer; text-decoration: none; border: 1px solid #ccc; background: #fff; color: #111;
        }
        .actions .primary { background: #B04A21; border-color: #B04A21; color: #fff; }

        @media print {
            body { background: #fff; padding: 0; }
            .receipt { width: 100%; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>

<div class="receipt">
    <div class="center">
        <div class="brand">LAZARA</div>
        <div class="muted">POS &amp; Sales Management</div>
        <div class="muted">Official Receipt</div>
    </div>

    <hr>

    <div class="row"><span>Order #</span><strong>{{ $order->order_number }}</strong></div>
    <div class="row"><span>Date</span><span>{{ $order->created_at->format('M d, Y g:i A') }}</span></div>
    <div class="row"><span>Customer</span><span>{{ $order->customer_name }}</span></div>
    <div class="row"><span>Payment</span><span>{{ $order->payment_label }}</span></div>
    <div class="row"><span>Status</span><span>{{ $order->status_label }}</span></div>

    <hr>

    @foreach ($order->items as $item)
        <div class="item-name">{{ $item->product_name }}</div>
        <div class="row">
            <span>{{ $item->quantity }} x {{ number_format($item->unit_price, 2) }}</span>
            <span>{{ number_format($item->line_total, 2) }}</span>
        </div>
    @endforeach

    <hr>

    <div class="row"><span>Subtotal</span><span>PHP {{ number_format($order->subtotal, 2) }}</span></div>
    <div class="row"><span>Tax ({{ rtrim(rtrim(number_format(config('lazara.tax_rate') * 100, 2), '0'), '.') }}%)</span><span>PHP {{ number_format($order->tax, 2) }}</span></div>
    <div class="row total"><span>TOTAL</span><span>PHP {{ number_format($order->total, 2) }}</span></div>

    <hr>

    <div class="center muted">
        Thank you for shopping with us!<br>
        Printed {{ now()->format('M d, Y g:i A') }}
    </div>
</div>

<div class="actions">
    <button class="primary" onclick="window.print()">Print</button>
    <a href="javascript:window.close()">Close</a>
</div>

<script>
    // Open the print dialog automatically
    window.addEventListener('load', () => setTimeout(() => window.print(), 300));
</script>
</body>
</html>