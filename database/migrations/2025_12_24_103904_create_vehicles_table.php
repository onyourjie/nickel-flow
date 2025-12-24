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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('plat_nomor')->unique();
            $table->enum('jenis', ['angkutan_orang', 'angkutan_barang']);
            $table->enum('asal', ['milik_sendiri', 'sewa']);
            $table->foreignId('region_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('konsumsi_bbm', 8, 2)->nullable()->comment('Liter per 100km');
            $table->date('jadwal_service_terakhir')->nullable();
            $table->date('jadwal_service_berikutnya')->nullable();
            $table->enum('status', ['tersedia', 'digunakan', 'maintenance'])->default('tersedia');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
