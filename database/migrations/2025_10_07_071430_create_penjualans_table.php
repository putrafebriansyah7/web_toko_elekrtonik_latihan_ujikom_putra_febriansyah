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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id('NoBon'); // Primary key NoBon
            $table->foreignId('Id_Admin')->constrained('admins', 'Id_Admin')->onDelete('cascade'); // Foreign key referencing Admins
            $table->date('Tgl');
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('bayar', 15, 2)->nullable();
            $table->decimal('kembali', 15, 2)->nullable();
            $table->decimal('diskon', 5, 2)->nullable();
            $table->string('status', 20)->default('lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
