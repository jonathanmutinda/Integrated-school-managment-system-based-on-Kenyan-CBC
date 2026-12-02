<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        abort(501, 'Teacher profile is not implemented yet.');
    }

    public function update(Request $request)
    {
        abort(501, 'Updating teacher profile is not implemented yet.');
    }
}