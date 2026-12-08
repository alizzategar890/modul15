<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __invoke(Request $request)
    {
        $pageTitle = 'My Profile';
        $user = Auth::user();

        return view('profile', compact('pageTitle', 'user'));
    }
}
