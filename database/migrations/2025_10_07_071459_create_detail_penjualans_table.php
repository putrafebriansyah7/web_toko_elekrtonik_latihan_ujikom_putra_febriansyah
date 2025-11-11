<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('detail_penjualans', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('NoBon')->constrained('penjualans','NoBon')->onDelete('cascade');
            $table->foreignId('Id_Barang')->constrained('barangs','Id_Barang')->onDelete('cascade');
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penjualans');
    }
};
