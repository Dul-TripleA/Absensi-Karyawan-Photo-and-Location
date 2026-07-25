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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users (karyawan yang check-in)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Kolom Foto: Menggunakan longText karena base64 string berukuran cukup besar
            $table->longText('photo');
            
            // Kolom Koordinat: Presisi standar untuk koordinat GPS (lat: 10,8 & lon: 11,8)
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            
            // Kolom Nama Kota/Wilayah hasil API OpenStreetMap
            $table->string('city_name');
            
            // Kolom Catatan Opsional (nullable berarti boleh kosong)
            $table->text('notes')->nullable();
            
            // Otomatis membuat kolom created_at (sebagai jam & tanggal check-in) dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};