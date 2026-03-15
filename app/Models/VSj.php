<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VSj extends Model
{
    protected $connection = 'mysql_second';
    protected $table = 'v_sj';
    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'No_PO',
        'Nama_PO',
        'Cust_ID',
        'company',
        'Lokasi',
        'Alamat',
        'Alamat_Cust',
        'salekode',
        'kolektor',
        'Projc_ID',
        'ProjectName',
        'PPN_kode',
        'Status',
        'TGLMULAI',
        'Jenis',
        'project_title',
        'no_sj',
        'ket',
        'Expd_ID',
        'tglbrk',
        'TglPerkSampai',
        'NoPolis',
        'NamaSupir',
        'NoHPSupir',
        'tglterima',
        'Penerima',
        'JabPenerima',
        'katagori',
        'INV_ID'
    ];

    public function cust()
    {
        return $this->belongsTo(cust::class, 'Cust_ID', 'Cust_id');
    }
}
