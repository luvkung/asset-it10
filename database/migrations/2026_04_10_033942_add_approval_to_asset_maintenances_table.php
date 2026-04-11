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
       Schema::table('asset_maintenances', function (Blueprint $table) {
    $table->string('approval_status')->default('draft'); 
    // draft / submitted / supervisor_approved / director_approved

    $table->string('submitted_by')->nullable();
    $table->string('approved_by_supervisor')->nullable();
    $table->string('approved_by_director')->nullable();

    $table->timestamp('submitted_at')->nullable();
    $table->timestamp('approved_supervisor_at')->nullable();
    $table->timestamp('approved_director_at')->nullable();
});    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_maintenances', function (Blueprint $table) {
            //
        });
    }
};
