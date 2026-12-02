<?php

namespace App\Http\Controllers\Accountant;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class ProfileController extends AccountantController
{
    public function show(): View
    {
        return $this->placeholder('My Profile', 'Your account details and password.', 'bi-person');
    }

    public function settings(): View
    {
        return $this->placeholder('Settings', 'Notification and display preferences.', 'bi-gear');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(Route::has('login') ? route('login') : '/');
    }
}
