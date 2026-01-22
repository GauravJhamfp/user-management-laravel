<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ManagerUser;

class UserController extends Controller 
{
    public function index()
    {
       $users = User::findOrFail(session('user_id'));
        return view('user.dashboard', compact('users'));
    }
}