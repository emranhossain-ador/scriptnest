<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $data = [];
        $data['title'] = 'Home';
        return view('frontend.home.home', $data);
    }



    public function all_scripts()
    {
        $data = [];
        $data['title'] = 'All Scripts';
        return view('frontend.pages.all-scripts', $data);
    }


    public function scriptDetails($id)
    {
        $data = [];
        $data['title'] = 'Script Details';
        $data['script_id'] = $id;
        return view('frontend.pages.script-details', $data);
    }
}
