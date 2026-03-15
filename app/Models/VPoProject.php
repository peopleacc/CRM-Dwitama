<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VPoProject extends Model
{
    protected $connection = 'mysql_second';

    protected $table = 'v_po_project';

    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'idtrans',
        'No_PO',
        'Nama_PO',
        'Cust_ID',
        'company',
        'Cabang',
        'NPWP',
        'alamat_cust',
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
        'no',
        'bln',
        'thn',
        'total',
        'tahun',
        'bulan',
    ];

    public function cust()
    {
        return $this->belongsTo(cust::class, 'Cust_ID', 'Cust_id');
    }

    public function project()
    {
        return $this->belongsTo(project::class, 'Projc_ID', 'Projc_ID');
    }
}
