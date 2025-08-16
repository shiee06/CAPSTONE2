<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use App\Models\FinishedGood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InventoryController extends Controller
{
	public function index(Request $request)
	{
		$materials = RawMaterial::query()->latest()->paginate(25);
		$goods = FinishedGood::query()->latest()->paginate(25);
		return response()->json([
			'rawMaterials' => $materials,
			'finishedGoods' => $goods,
		]);
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'type' => ['required','in:raw,finished'],
			'name' => ['required','string','max:255'],
			'sku' => ['nullable','string','max:100'],
			'quantity' => ['required','numeric','min:0'],
			'reorder_point' => ['nullable','numeric','min:0'],
			'safety_stock' => ['nullable','numeric','min:0'],
		]);

		$model = $validated['type'] === 'raw' ? new RawMaterial() : new FinishedGood();
		$model->fill([
			'name' => $validated['name'],
			'sku' => $validated['sku'] ?? null,
			'quantity' => $validated['quantity'],
			'reorder_point' => $validated['reorder_point'] ?? 0,
			'safety_stock' => $validated['safety_stock'] ?? 0,
		]);
		$model->save();

		return response()->json($model, 201);
	}

	public function show(string $id)
	{
		$item = RawMaterial::find($id) ?? FinishedGood::findOrFail($id);
		return response()->json($item);
	}

	public function update(Request $request, string $id)
	{
		$validated = $request->validate([
			'name' => ['sometimes','string','max:255'],
			'sku' => ['nullable','string','max:100'],
			'quantity' => ['sometimes','numeric','min:0'],
			'reorder_point' => ['nullable','numeric','min:0'],
			'safety_stock' => ['nullable','numeric','min:0'],
		]);

		$item = RawMaterial::find($id) ?? FinishedGood::findOrFail($id);
		$item->fill($validated);
		$item->save();
		return response()->json($item);
	}

	public function destroy(string $id)
	{
		$item = RawMaterial::find($id) ?? FinishedGood::findOrFail($id);
		$item->delete();
		return response()->json(['deleted' => true]);
	}
}
