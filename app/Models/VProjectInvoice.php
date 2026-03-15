<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VProjectInvoice extends Model
{
    protected $connection = 'mysql_second';
    protected $table = 'v_project_invoice';
    public $timestamps = false; // View tidak memiliki timestamp

    protected $fillable = [
        'Cust_ID',
        'company',
        'alamat_cust',
        'NPWP',
        'BLTH',
        'Inv_id',
        'Projc_ID',
        'KD_biaya',
        'tglbuat',
        'PPN',
        'Discont',
        'Nilai',
        'NilaiPPN',
        'NilaiDisc',
        'Total',
        'tgl',
        'ke',
        'STATUS',
        'KODE_PPN',
        'TGLCETAK',
        'JMLCETAK',
        'TGLBAYAR',
        'KODERESI',
        'TGLTERIMA',
        'No_Inv',
        'kode_ext',
        'nonPriode',
        'stspriode',
        'kode_inv',
        'nama_invoice',
        'NO_PO',
        'ProjectName',
        'project_title',
        'Nama_po',
        'Lokasi',
        'Alamat',
        'PPN_kode',
        'stsproject',
        'Jenis',
        'WIl'
    ];

    public function cust()
    {
        return $this->belongsTo(cust::class, 'Cust_ID', 'Cust_id');
    }
}
