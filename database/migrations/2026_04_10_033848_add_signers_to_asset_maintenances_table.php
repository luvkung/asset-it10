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

    // ผู้จัดทำ
    $table->string('created_by_emp')->nullable();

    // หัวหน้างาน
    $table->string('supervisor_emp')->nullable();

    // ผู้อำนวยการ
    $table->string('director_emp')->nullable();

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
