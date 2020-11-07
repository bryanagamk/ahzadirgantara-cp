<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    public $incrementing = false;

    protected $table = 'tbl_admin';
    protected $primaryKey = 'guid_admin';
    protected $guard = 'admin';

    protected $fillable = [
        'nama',
        'guid_admin',
        'email',
        'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    public function getEmailAttribute($value)
    {
        return strtolower($value);
    }
}
