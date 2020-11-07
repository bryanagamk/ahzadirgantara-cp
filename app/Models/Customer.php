<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'tbl_customer';
    protected $primaryKey = 'id_customer';

    protected $fillable = [
        'guid_customer',
        'name',
        'logo',
    ];
}
