<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
	use HasFactory;

	protected $fillable = [
		'customer_id','order_number','status','subtotal','tax','total'
	];

	public function items()
	{
		return $this->hasMany(OrderItem::class);
	}

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}
}
