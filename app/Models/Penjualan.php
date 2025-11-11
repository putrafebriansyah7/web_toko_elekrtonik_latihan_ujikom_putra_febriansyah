<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';
    protected $primaryKey = 'NoBon';
    protected $fillable = ['Id_Admin', 'Tgl', 'total','bayar','kembali', 'diskon', 'status'];
    public $timestamps = true;

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'Id_Admin', 'Id_Admin');
    }

    public function detail_penjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'NoBon', 'NoBon');
    }
}
