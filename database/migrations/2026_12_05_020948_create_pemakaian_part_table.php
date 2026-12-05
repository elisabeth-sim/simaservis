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


        Schema::create('pemakaian_part', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tiket_id')->constrained('tiket_servis')->cascadeOnDelete();
    $table->foreignId('part_id')->constrained('suku_cadang')->restrictOnDelete();
    $table->unsignedInteger('jumlah');
    $table->unsignedBigInteger('harga_satuan');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemakaian_part');
    }
};
