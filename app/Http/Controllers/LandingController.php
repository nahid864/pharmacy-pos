<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        if (session()->has('user_id')) {
            return redirect()->route('admin.dashboard.index');
        }

        return view('landing');
    }
}
