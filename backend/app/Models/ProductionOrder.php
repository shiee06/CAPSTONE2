<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionOrder extends Model
{
	use HasFactory;

	protected $fillable = [
		'sales_order_id','finished_good_id','quantity','status','scheduled_at','started_at','completed_at'
	];

	public function stages()
	{
		return $this->hasMany(ProductionStage::class);
	}

	public function finishedGood()
	{
		return $this->belongsTo(FinishedGood::class);
	}

	public function salesOrder()
	{
		return $this->belongsTo(SalesOrder::class);
	}
}
