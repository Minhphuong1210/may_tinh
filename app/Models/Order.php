<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code', 'user_id', 'promotion_id',
        'recipient_name', 'recipient_phone', 'recipient_email',
        'recipient_address', 'recipient_province', 'recipient_district', 'recipient_ward',
        'subtotal', 'discount_amount', 'shipping_fee', 'total',
        'status', 'payment_method', 'payment_status', 'note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
