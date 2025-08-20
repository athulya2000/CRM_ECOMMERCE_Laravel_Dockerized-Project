<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Customer;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['order_number', 'customer_id', 'total_amount', 'status'];

    public function customer() {
        return $this->belongsTo(Customer::class);
    }


    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
