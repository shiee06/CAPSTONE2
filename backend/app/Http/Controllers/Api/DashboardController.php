<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use App\Models\FinishedGood;
use App\Models\SalesOrder;
use App\Models\ProductionOrder;

class DashboardController extends Controller
{
	public function stats()
	{
		return response()->json([
			'raw_materials' => RawMaterial::count(),
			'finished_goods' => FinishedGood::count(),
			'orders_pending' => SalesOrder::where('status','pending')->count(),
			'orders_in_production' => SalesOrder::where('status','in_production')->count(),
		]);
	}

	public function inventoryReport()
	{
		return response()->json([
			'low_stock' => RawMaterial::whereColumn('quantity','<','reorder_point')->get(),
		]);
	}

	public function productionReport()
	{
		return response()->json([
			'by_status' => ProductionOrder::selectRaw('status, count(*) as count')->groupBy('status')->get(),
		]);
	}

	public function ordersReport()
	{
		return response()->json([
			'by_status' => SalesOrder::selectRaw('status, count(*) as count')->groupBy('status')->get(),
		]);
	}
}
