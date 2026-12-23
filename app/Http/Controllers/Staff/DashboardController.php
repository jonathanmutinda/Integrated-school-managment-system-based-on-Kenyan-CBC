<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('staff.dashboard');
    }
}
=======
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
       return view('staff.dashboard');
    }
}
>>>>>>> origin/main
