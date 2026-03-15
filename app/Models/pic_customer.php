<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pic_customer extends Model
{
    protected $connection = 'mysql_second';

    protected $table = 'crm_customer_pic';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'Cust_id',
        'nama',
        'email',
        'telp',
        'telp1',
        'jabatan',
    ];

    public function cust()
    {
        return $this->belongsTo(cust::class, 'Cust_id', 'Cust_id');
    }
}
