<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/** Generic "coming soon" page so every sidebar link resolves. */
class PageController extends Controller
{
    public function show(string $title, string $section): View
    {
        return view('reception.placeholder', compact('title', 'section'));
    }
}
