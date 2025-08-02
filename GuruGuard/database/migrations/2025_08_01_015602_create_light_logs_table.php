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
        Schema::create('light_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('guru_id')->constrained('gurus');
    $table->string('lamp_id'); // 'lamp_1', 'lamp_2'
    $table->string('status'); // 'on' atau 'off'
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('light_logs');
    }
};
