<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    protected $table = 'tbl_recipient';
    protected $primaryKey = 'id_recipient';

    protected $fillable = [
        'guid_recipient',
        'name',
        'email',
        'flag',
    ];
}
