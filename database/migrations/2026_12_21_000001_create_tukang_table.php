<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tukang', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('nama');
            $table->string('spesialisasi')->index();
            $table->unsignedInteger('pengalaman_tahun');
            $table->unsignedInteger('harga_min');
            $table->unsignedInteger('harga_max');
            $table->text('alamat');
            $table->string('kota_kecamatan')->index();
            $table->string('kontak')->unique();
            $table->decimal('rata_rata_rating', 3, 2)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tukang');
    }
};
