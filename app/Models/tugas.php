<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tugas extends Model
{
    protected $table = 'tugas';

    use SoftDeletes;

    protected $fillable = [
        'judul',
        'deskripsi',
        'status'
    ];
}
