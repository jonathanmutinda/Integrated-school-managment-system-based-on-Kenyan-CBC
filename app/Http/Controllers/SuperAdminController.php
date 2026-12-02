<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('super-admin.dashboard');
    }
}