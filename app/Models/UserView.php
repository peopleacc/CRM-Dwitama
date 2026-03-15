<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserView extends Model
{
    protected $table = 'view-user';

    protected $fillable = [
        'cust_id',
        'user_id',
    ];
}
