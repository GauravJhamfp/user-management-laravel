<?php

namespace App\Models;
use App\Models\ManagerUser;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile',
        'role',
        'profile_image',
        'password',
        'created_by',
    ];

    protected $hidden = [
        'password',
    ];

    public $timestamps = true;

    // Users created by this manager
    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    // Manager who created this user
    public function manager()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

     // Manager → Users
    public function managedUsers()
    {
        return $this->belongsToMany(
            User::class,
            'manager_users',
            'manager_id',
            'user_id'
        );
    }

//     public function users()
// {
//     return $this->hasMany(User::class, 'manager_id');
// }

    // User → Manager
    public function managers()
    {
        return $this->belongsToMany(
            User::class,
            'manager_users',
            'user_id',
            'manager_id'
        );
    }
}
