<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VAlat extends Model
{
    protected $connection = 'mysql_second';
    protected $table = 'v_alat';
    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'alat_id',
        'nama',
        'alat_detil',
        'type',
        'merk',
        'hargasewa',
        'hargabeli',
        'status'
    ];
}
