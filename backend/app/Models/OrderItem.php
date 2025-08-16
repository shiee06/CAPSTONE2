<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
	use HasFactory;

	protected $fillable = [
		'sales_order_id','finished_good_id','quantity','price','total'
	];

	public function order()
	{
		return $this->belongsTo(SalesOrder::class, 'sales_order_id');
	}

	public function finishedGood()
	{
		return $this->belongsTo(FinishedGood::class);
	}
}
