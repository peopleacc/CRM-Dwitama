<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VKembalidetil extends Model
{
    protected $connection = 'mysql_second';
    protected $table = 'v_kembalidetil';
    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'No_KBL',
        'Projc_ID',
        'Ket',
        'tglkembali',
        'tgl',
        'Penerima',
        'JabPenerima',
        'STATUS',
        'Inv_id',
        'alat_id',
        'alat_detil',
        'nama',
        'type',
        'merk',
        'satuan',
        'harga',
        'jumlah',
        'jmlkbl',
        'sisa'
    ];
}
