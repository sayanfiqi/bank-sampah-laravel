<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    protected $fillable = [
        'nama_warga',
        'jenis_sampah',
        'berat',
        'poin',
        'tanggal_setor',
        'alamat'
    ];
}