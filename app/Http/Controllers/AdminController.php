<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
     { $users = User::all(['id', 'name', 'email', 'role']);
      return view('admin.index', compact('users')); }
}
