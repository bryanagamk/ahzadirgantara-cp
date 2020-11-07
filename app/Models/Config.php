<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    protected $table = 'tbl_config';
    protected $primaryKey = 'id_config';

    protected $fillable = [
        'guid_config',
        'key',
        'value',
    ];
}
