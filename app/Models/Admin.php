<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $primaryKey = 'id_admin';
    protected $fillable = ['nama', 'username', 'pass', 'email'];

    // public function pinjam()
    // {
    //     return $this->hasMany(pinjam::class, 'id_admin');
    // }
}
