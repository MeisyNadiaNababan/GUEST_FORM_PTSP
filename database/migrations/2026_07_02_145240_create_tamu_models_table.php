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
        Schema::create('tamu_models', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->dateTime('tanggal_waktu');
            $table->string('instansi_perusahaan')->nullable();
            $table->string('no_telepon');
            $table->text('alamat');
            $table->string('bertemu_dengan');
            $table->text('keperluan');
            $table->enum('status', ['belum_ditangani', 'sudah_ditangani'])->default('belum_ditangani');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu_models');
    }
}; 