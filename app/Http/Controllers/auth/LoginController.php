<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        $data = [];
        $data['title'] = 'Login';
        return view('auth.login', $data);
    }
    
    public function register()
    {
        $data = [];
        $data['title'] = 'Register';
        return view('auth.registration', $data);
    }
    
    public function forgotPassword()
    {
        $data = [];
        $data['title'] = 'Forgot Password';
        return view('auth.forgot-password', $data);
    }
}
