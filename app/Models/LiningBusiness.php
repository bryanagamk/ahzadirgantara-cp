<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiningBusiness extends Model
{
    protected $table = 'tbl_lining';
    protected $primaryKey = 'id_lining';

    protected $fillable = [
        'guid_lining',
        'lining',
    ];
}
