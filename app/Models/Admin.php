<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'tb_admin';
    protected $primaryKey = 'admin_id';
    protected $fillable = ['admin_name', 'username', 'password', 'admin_telp', 'admin_email'];
    public $timestamps = false;
}