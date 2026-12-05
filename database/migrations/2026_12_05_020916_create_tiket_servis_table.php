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

        Schema::create('tiket_servis', function (Blueprint $table) {
    $table->id();
    $table->string('no_tiket', 30)->unique();
    $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
    $table->foreignId('teknisi_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('jenis_perangkat', 50);
    $table->string('merek', 50);
    $table->string('no_seri', 100)->nullable();
    $table->text('keluhan');
    $table->string('kelengkapan')->nullable();
    $table->string('foto')->nullable();
    $table->string('status', 40)->default('Diterima')->index();
    $table->unsignedBigInteger('biaya_jasa')->default(0);
    $table->timestamp('tgl_masuk')->useCurrent()->index();
    $table->timestamp('tgl_selesai')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket_servis');
    }
};
