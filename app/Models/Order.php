<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'payment_method',
        'status',
        'subtotal',
        'tax',
        'total',
        'staff_note',
    ];

    // Relationships
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Only completed orders count as sales
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Group order statuses
    public function getStatusGroupAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            default     => 'pending',
        };
    }

    // Payment method display labels
    public function getPaymentLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'ewallet'       => 'E-Wallet',
            'card'          => 'Card',
            'pay_at_pickup' => 'Pay at Pickup',
            default         => $this->payment_method,
        };
    }

    // Status display labels
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'       => 'New',
            'preparing' => 'Preparing',
            'ready'     => 'Ready for pickup',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default     => ucfirst($this->status),
        };
    }

    // Check if order status is final
    public function isFinal(): bool
    {
        return in_array($this->status, ['completed', 'cancelled']);
    }

    // Data for the Update Order Status popup
    public function statusPayload(): array
    {
        return [
            'number'   => $this->order_number,
            'customer' => $this->customer_name,
            'status'   => $this->status === 'new'
                ? 'preparing'
                : $this->status,
            'note'     => '',
            'action'   => route('staff.orders.status', $this),
        ];
    }

    // Data for the Order Details popup
    public function modalData(): array
    {
        return [
            'number'   => $this->order_number,
            'group'    => $this->status_group,
            'label' => $this->status_label,
            'date'     => $this->created_at?->format('M d, Y g:i A'),
            'customer' => $this->customer_name,
            'payment'  => $this->payment_label,

            'items' => $this->items->map(fn ($item) => [
                'name'  => $item->product_name,
                'qty'   => $item->quantity,
                'unit'  => number_format($item->unit_price, 2),
                'total' => number_format($item->line_total, 2),
            ])->all(),

            'subtotal' => number_format($this->subtotal, 2),
            'tax'      => number_format($this->tax, 2),
            'total'    => number_format($this->total, 2),
            'receipt'  => route('receipt', $this),
        ];
    }
}
