<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishedGood extends Model
{
	use HasFactory;

	protected $fillable = [
		'name','sku','quantity','reorder_point','safety_stock'
	];
}
