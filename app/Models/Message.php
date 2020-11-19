<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'tbl_message';
    protected $primaryKey = 'id_message';

    protected $fillable = [
        'guid_message',
        'name',
        'email',
        'company',
        'message',
    ];
}
