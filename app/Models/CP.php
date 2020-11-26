<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CP extends Model
{
    protected $table = 'tbl_cp';
    protected $primaryKey = 'id_cp';

    protected $fillable = [
        'guid_cp',
        'name',
        'email',
        'phone',
    ];
}
