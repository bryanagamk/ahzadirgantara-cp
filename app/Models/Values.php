<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Values extends Model
{
    protected $table = 'tbl_values';
    protected $primaryKey = 'id_values';

    protected $fillable = [
        'guid_values',
        'name',
        'content',
        'logo',
    ];
}
