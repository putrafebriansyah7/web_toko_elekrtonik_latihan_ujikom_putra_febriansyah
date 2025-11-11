<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
        protected $table = 'barangs';
        protected $primaryKey = 'Id_Barang';
        protected $fillable = ['Nama_Barang', 'Harga', 'Stok', 'Satuan', 'foto'];
        public $timestamps = true;
    
     public function detail_penjualans()
    {
        return $this->hasMany(Detail_penjualans::class, 'Id_Barang', 'Id_Barang');
    }
}
