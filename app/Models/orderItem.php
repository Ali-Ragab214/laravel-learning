<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'product_name',
        'quantity',
        'price'
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }   // Define the relationship to the order model
    //this means that each order item belongs to one order, and we can access the order details from the order item using this relationship.

}
