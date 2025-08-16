<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('bill_of_materials', function (Blueprint $table) {
			$table->id();
			$table->foreignId('finished_good_id')->constrained('finished_goods')->cascadeOnDelete();
			$table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
			$table->decimal('quantity_per_unit', 12, 3);
			$table->timestamps();
			$table->unique(['finished_good_id','raw_material_id']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('bill_of_materials');
	}
};
