<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index ()
    {
//        return '1st bd mysql 8 laravel_api users';

        return User::all();
    }
}
