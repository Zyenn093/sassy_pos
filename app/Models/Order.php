<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'order_type',
        'table_number',
        'payment_method',
        'payment_status',
        'notes',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'sales_channel',
        'refund_status',
        'refund_amount',
        'refund_reason',
        'refunded_at',
        'register_session_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'completed' => 'completed',
            'pending' => 'pending',
            'processing' => 'processing',
            'cancelled' => 'cancelled',
            default => 'pending',
        };
    }
}

