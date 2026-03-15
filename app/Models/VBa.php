<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VBa extends Model
{
    protected $connection = 'mysql_second';
    protected $table = 'v_ba';
    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'No_PO',
        'Nama_PO',
        'Cust_ID',
        'company',
        'Lokasi',
        'Alamat',
        'salekode',
        'kolektor',
        'Projc_ID',
        'ProjectName',
        'PPN_kode',
        'Status',
        'TGLMULAI',
        'Jenis',
        'project_title',
        'no_ba',
        'ket',
        'tglba',
        'TglPerk',
        'PelaksanA',
        'JabPelaksana',
        'Ket_Pekerjaan',
        'type',
        'tinggi',
        'Pemeriksa',
        'JabPemeriksa',
        'sts',
        'INV_ID'
    ];

    public function cust()
    {
        return $this->belongsTo(cust::class, 'Cust_ID', 'Cust_id');
    }
}
