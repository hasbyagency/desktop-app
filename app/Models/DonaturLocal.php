<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonaturLocal extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_donatur',
        'sapaan',
        'nama',
        'nomor_handphone',
        'alamat',
        'npwz',
        'npwp',
        'kode_pos',
        'is_synced',
    ];
}