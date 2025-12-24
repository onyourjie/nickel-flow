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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->comment('Admin yang membuat booking');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->dateTime('tgl_mulai');
            $table->dateTime('tgl_selesai');
            $table->string('tujuan');
            $table->text('keperluan')->nullable();
            $table->decimal('bbm_awal', 8, 2)->nullable()->comment('Liter BBM saat mulai');
            $table->decimal('bbm_akhir', 8, 2)->nullable()->comment('Liter BBM saat selesai');
            $table->integer('km_awal')->nullable();
            $table->integer('km_akhir')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'selesai'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
