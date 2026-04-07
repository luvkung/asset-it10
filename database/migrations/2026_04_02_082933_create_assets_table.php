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
	Schema::create('assets', function (Blueprint $table) {
    		$table->id();
    		$table->string('asset_code')->unique();
    		$table->string('serial_number')->nullable();
    		$table->string('name');
    		$table->string('brand')->nullable();
    		$table->string('model')->nullable();
    		$table->foreignId('category_id')->constrained('asset_categories');
    		$table->foreignId('department_id')->constrained('departments');
    		$table->foreignId('location')->nullable();
    		$table->foreignId('current_user')->nullable();
    		$table->date('purchase_date')->nullable();
    		$table->date('procurement')->nullable();
    		$table->date('warranty_start')->nullable();
    		$table->date('warranty_end')->nullable();
    		$table->enum('status', ['active','spare','repair','retired'])->default('active');
    		$table->text('note')->nullable();
    		$table->timestamps();
    		$table->softDeletes();
	});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
