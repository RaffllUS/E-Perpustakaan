<?php

namespace Modules\Buku\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    /**
     * Kunci utama yang digunakan oleh tabel.
     *
     * @var string
     */
    protected $primaryKey = 'id_buku';

    /**
     * Memberitahu Laravel untuk menggunakan 'id_buku' saat mencari data dari URL.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'id_buku';
    }

    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var array
     */
    protected $fillable = [
        'judul',
        'pengarang',
        'thn_terbit',
        'stok',
        'lokasi_rak',
        'kategori',
        'cover_buku',
    ];
}
