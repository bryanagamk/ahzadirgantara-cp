<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tools extends Model
{
    protected $table = 'tbl_tools';
    protected $primaryKey = 'id_tools';

    protected $fillable = [
        'guid_tools',
        'name',
        'image',
    ];
}
