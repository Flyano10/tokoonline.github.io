<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'status', 'total_amount', 'payment_method', 'address_id', 'notes',
        // tambahkan field lain sesuai kebutuhan
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Jika ada relasi ke item pesanan, misal OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }
} 