<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'tbl_service';
    protected $primaryKey = 'id_service';

    protected $fillable = [
        'guid_service',
        'service',
        'desc',
        'icon',
    ];
}
