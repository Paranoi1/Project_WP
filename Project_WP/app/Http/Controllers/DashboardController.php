<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = User::with('role')->find(Auth::id());

        return view('dashboard', compact('user'));
    }
}