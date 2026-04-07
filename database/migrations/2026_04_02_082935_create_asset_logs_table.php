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
Schema::create('asset_logs', function (Blueprint $table) {
    $table->id();

    $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();

    $table->string('action'); // create, update, transfer, repair
    $table->text('detail')->nullable();

    $table->foreignId('created_by')->constrained('users');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_logs');
    }
};
