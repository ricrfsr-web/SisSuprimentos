<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function select()
    {
        $user = Auth::user();
        $profiles = $user->profiles()->get();
        return view('auth.select_profile', compact('profiles'));
    }

    public function setProfile(Request $request)
    {
        // Profile system removed - this route should not be accessed
        abort(403, 'Profile selection is no longer supported');
    }
}
