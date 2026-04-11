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
   Schema::create('maintenance_results', function (Blueprint $table) {
    $table->id();

    $table->foreignId('maintenance_id')->constrained('asset_maintenances')->cascadeOnDelete();
    $table->foreignId('item_id')->constrained('maintenance_items');

    $table->string('result'); // ok / fail
    $table->text('remark')->nullable();

    $table->timestamps();
});    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_results');
    }
};
