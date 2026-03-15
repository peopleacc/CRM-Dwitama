<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VNilaiProject extends Model
{
    protected $connection = 'mysql_second';
    protected $table = 'v_nilai_project';
    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'projc_id',
        'total'
    ];
}
