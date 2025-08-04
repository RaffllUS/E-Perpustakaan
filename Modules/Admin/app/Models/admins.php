<?php

namespace Modules\Admin\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Admin\Database\Factories\AdminModelFactory;

class admins extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $primaryKey = 'id_admin';
    protected $fillable = ['nama', 'username', 'pass', 'email'];

    // protected static function newFactory(): AdminModelFactory
    // {
    //     // return AdminModelFactory::new();
    // }
}
