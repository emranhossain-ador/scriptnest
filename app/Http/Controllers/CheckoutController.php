<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $data = [];
        $data['title'] = 'Checkout';
        return view('frontend.pages.checkout', $data);
    }


    public function shopping_cart()
    {
        $data = [];
        $data['title'] = 'Shopping Cart';
        return view('frontend.pages.shopping-cart', $data);
    }
}
