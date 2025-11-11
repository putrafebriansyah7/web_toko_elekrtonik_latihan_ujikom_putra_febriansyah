<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';
    protected $primaryKey = 'Id_Admin';
    public $timestamps = true;

    protected $fillable = [
        'Username',
        'Password',
    ];

    protected $hidden = [
        'Password',
    ];

    /**
     * Override fungsi default Laravel agar pakai kolom 'Password' (huruf besar)
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'Id_Admin', 'Id_Admin');
    }
}
