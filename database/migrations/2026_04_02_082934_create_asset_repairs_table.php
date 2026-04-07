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
      Schema::create('asset_repairs', function (Blueprint $table) {
    $table->id();

    $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();

    $table->text('problem');
    $table->text('repair_detail')->nullable();
    $table->dateTime('repair_date')->nullable();
    $table->decimal('cost', 10, 2)->default(0);

    $table->string('vendor')->nullable();

    $table->enum('status', ['pending','in_progress','done'])->default('pending');

    $table->foreignId('created_by')->constrained('users');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_repairs');
    }
};
