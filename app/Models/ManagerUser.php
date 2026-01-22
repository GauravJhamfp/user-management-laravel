<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerUser extends Model
{
    protected $table = 'manager_users';

    protected $fillable = [
        'manager_id',
        'user_id',
    ];
}
