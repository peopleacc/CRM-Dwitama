<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class dwt_kembali extends Model
{
    protected $table = 'dwt_kembali';

    protected $connection = 'mysql';

    protected $primaryKey = 'id';

    public $timestamps = false;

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
        'Cust_id',

    ];

    public function cust()
    {
        return $this->belongsTo(cust::class, 'Cust_ID', 'Cust_id');
    }
}
