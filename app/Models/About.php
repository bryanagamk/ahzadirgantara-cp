<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $table = 'tbl_about';
    protected $primaryKey = 'id_about';

    protected $fillable = [
        'guid_about',
        'about',
    ];
}
