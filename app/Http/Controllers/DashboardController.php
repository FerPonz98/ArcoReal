<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        return view('dashboard.index');
    }

    public function admin(Request $request): View
    {
        return view('dashboard.admin');
    }

    public function user(Request $request): View
    {
        return view('dashboard.user');
    }
}