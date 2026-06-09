<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $data = [];
        $data['title'] = 'Profile';
        return view('frontend.dashboard.profile');
    }


    public function orderList()
    {
        $data = [];
        $data['title'] = 'Order List';
        return view('frontend.dashboard.orders-list', $data);
    }


    public function passwordChange()
    {
        $data = [];
        $data['title'] = 'Password Change';
        return view('frontend.dashboard.password-change', $data);
    }




    public function licenses()
    {
        $data = [];
        $data['title'] = 'Licenses';
        return view('frontend.dashboard.licenses', $data);
    }
}
