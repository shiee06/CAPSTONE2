<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionStage extends Model
{
	use HasFactory;

	protected $fillable = [
		'production_order_id','name','sequence','status','started_at','completed_at'
	];

	public function order()
	{
		return $this->belongsTo(ProductionOrder::class, 'production_order_id');
	}
}
