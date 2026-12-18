<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function index()
    {
        $user='John Doe';
        return view('users.user', ['user'=>$user]);
        return response()->json(['message' => 'User index']);
    }
}