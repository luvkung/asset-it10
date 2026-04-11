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
     Schema::create('maintenance_reports', function (Blueprint $table) {
    $table->id();

    $table->integer('year');
    $table->foreignId('department_id')->constrained();

    $table->string('created_by_emp');

    $table->string('supervisor_emp');
    $table->string('director_emp');

    $table->string('status')->default('draft'); 
    // draft / submitted / supervisor_approved / director_approved

    $table->timestamps();
});    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_reports');
    }
};
