<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'tbl_banner';
    protected $primaryKey = 'id_banner';

    protected $fillable = [
        'guid_banner',
        'banner',
        'img',
        'index',
    ];
}
