<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'phone',
        'role',
        'is_active',
        'password',
    ];

    // Display full name with proper capitalization
    public function getNameAttribute(): string
    {
        return Str::title("{$this->first_name} {$this->last_name}");
    }

    // Capitalize first name when retrieving
    public function getFirstNameAttribute($value): string
    {
        return Str::title($value);
    }

    // Capitalize last name when retrieving
    public function getLastNameAttribute($value): string
    {
        return Str::title($value);
    }

    // Capitalize first name before saving
    public function setFirstNameAttribute($value): void
    {
        $this->attributes['first_name'] = Str::title(trim($value));
    }

    // Capitalize last name before saving
    public function setLastNameAttribute($value): void
    {
        $this->attributes['last_name'] = Str::title(trim($value));
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    // Relationships
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Cart summary
    public function cartSummary(): array
    {
        $this->cartItems()
            ->whereDoesntHave('product', fn ($q) => $q->where('is_active', true))
            ->delete();

        $items = $this->cartItems()
            ->with('product.category')
            ->get();

        $subtotal = $items->sum(
            fn ($i) => $i->product->price * $i->quantity
        );

        $tax = round($subtotal * config('lazara.tax_rate'), 2);

        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'tax'      => $tax,
            'total'    => $subtotal + $tax,
        ];
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_active_at' => 'datetime',
        ];
    }
}
