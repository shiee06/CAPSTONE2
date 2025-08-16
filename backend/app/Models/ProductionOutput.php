<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionOutput extends Model
{
	use HasFactory;

	protected $fillable = [
		'production_order_id','production_stage_id','quantity','defect_count','logged_at'
	];

	public function order()
	{
		return $this->belongsTo(ProductionOrder::class, 'production_order_id');
	}

	public function stage()
	{
		return $this->belongsTo(ProductionStage::class, 'production_stage_id');
	}
}
