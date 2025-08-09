<?php

namespace Modules\Buku\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// use Modules\Buku\Database\Factories\BukuFactory;

class buku extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'judul_buku',
        'penulis',
        'tahun_terbit',
        'jumlah_stok',
        'lokasi_rak',
        'kategori',
        'cover_buku',
    ];
}
