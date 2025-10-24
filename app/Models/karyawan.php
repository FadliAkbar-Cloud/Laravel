<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// cara menggunakan hasfactory
use Illuminate\Database\Eloquent\Factories\HasFactory;
//hasfactory adalah trait untuk mempermudah pembuatan data dummy maksudnya untuk keperluan testing misalnya
class karyawan extends Model
{
    use HasFactory;
    protected $table = 'karyawan';
    protected $fillable = [
        'nama',
        'jabatan',
        'email',
        'telepon',
        'alamat',
        'gaji',
        'tanggal_masuk',
    ];
    
}
