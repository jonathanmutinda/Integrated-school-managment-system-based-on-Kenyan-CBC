<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        abort(501, 'Attendance is not implemented yet.');
    }

    public function store(Request $request)
    {
        abort(501, 'Saving attendance is not implemented yet.');
    }
}