<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id('Id_Barang');
            $table->string('Nama_Barang', 150);
            $table->decimal('Harga', 15, 2);
            $table->integer('Stok')->default(0);
            $table->string('Satuan', 50)->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
