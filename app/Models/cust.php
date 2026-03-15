<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cust extends Model
{
    protected $connection = 'mysql_second';

    protected $table = 'ls_customer';

    protected $primaryKey = 'Cust_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'Cust_id',
        'Company',
        'alamat',
        'city',
        'Poscode',
        'Phone',
        'NPWP',
        'cabang',
        'status',
        'jns_customer',
    ];

    public function userViews()
    {
        return $this->hasMany(UserView::class, 'cust_id', 'Cust_id');
    }

    public function dwt_kembali()
    {
        return $this->hasMany(dwt_kembali::class, 'Cust_ID', 'Cust_id');
    }

    public function vsj()
    {
        return $this->hasMany(VSj::class, 'Cust_ID', 'Cust_id');
    }

    public function vba()
    {
        return $this->hasMany(VBa::class, 'Cust_ID', 'Cust_id');
    }

    public function vprojectinvoice()
    {
        return $this->hasMany(VProjectInvoice::class, 'Cust_ID', 'Cust_id');
    }

    public function vpoproject()
    {
        return $this->hasMany(VPoProject::class, 'Cust_ID', 'Cust_id');
    }

    public function pic_customer()
    {
        return $this->hasMany(pic_customer::class, 'Cust_id', 'Cust_id');
    }

    public function vpo()
    {
        return $this->hasMany(VPo::class, 'Cust_ID', 'Cust_id');
    }
}
