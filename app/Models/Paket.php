<?php

namespace App\Models;
use HasFactory;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'tb_paket'; 
    protected $primaryKey = 'id_paket';

    protected $fillable = [
        'id_paket',
        'kode_resi',
        'nama_pengirim',
        'tujuan_kota',
        'berat_kg',
        'tanggal_kirim',
        'status',
        'created_at',
        'updated_at',
    ];
}
