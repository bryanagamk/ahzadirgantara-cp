<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $table = 'tbl_facility';
    protected $primaryKey = 'id_facility';

    protected $fillable = [
        'guid_facility',
        'name',
        'image',
    ];
}
