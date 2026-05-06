<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'game_id', 'product_id', 'user_id',
        'player_id', 'server_id', 'player_name',
        'whatsapp', 'email', 'payment_method',
        'price', 'status', 'notes'
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        static::creating(function ($order) {
            $order->order_number = 'RG-' . strtoupper(uniqid()) . rand(100, 999);
        });
    }
}