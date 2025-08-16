<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
	public function index()
	{
		$orders = SalesOrder::with('items')->latest()->paginate(20);
		return response()->json($orders);
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'customer_id' => ['required','exists:customers,id'],
			'items' => ['required','array','min:1'],
			'items.*.finished_good_id' => ['required','exists:finished_goods,id'],
			'items.*.quantity' => ['required','numeric','min:0.001'],
			'items.*.price' => ['required','numeric','min:0'],
		]);

		$order = new SalesOrder();
		$order->customer_id = $validated['customer_id'];
		$order->order_number = 'SO-'.Str::upper(Str::random(8));
		$order->status = 'pending';
		$order->subtotal = 0; $order->tax = 0; $order->total = 0;
		$order->save();

		$subtotal = 0;
		foreach ($validated['items'] as $item) {
			$total = round($item['quantity'] * $item['price'], 2);
			OrderItem::create([
				'sales_order_id' => $order->id,
				'finished_good_id' => $item['finished_good_id'],
				'quantity' => $item['quantity'],
				'price' => $item['price'],
				'total' => $total,
			]);
			$subtotal += $total;
		}
		$order->subtotal = $subtotal;
		$order->tax = round($subtotal * 0.12, 2);
		$order->total = $order->subtotal + $order->tax;
		$order->save();

		return response()->json($order->load('items'), 201);
	}

	public function show(SalesOrder $order)
	{
		return response()->json($order->load('items'));
	}

	public function update(Request $request, SalesOrder $order)
	{
		$validated = $request->validate([
			'status' => ['sometimes','in:pending,confirmed,in_production,ready,shipped,completed,cancelled']
		]);
		$order->fill($validated);
		$order->save();
		return response()->json($order);
	}

	public function destroy(SalesOrder $order)
	{
		$order->delete();
		return response()->json(['deleted' => true]);
	}
}
