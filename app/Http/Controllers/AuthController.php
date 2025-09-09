<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index () {
        return view('login');
    }

    public function login (Request $request) {
        // validate the request
        $request->validate([
            'password' => 'required'
        ]);

        $password = 'Enrise';

        if ($request->password == $password) {
            // log the user in
            $user = User::first();

            if ($user) {
                Auth::login($user);
            } else {
                $user = User::factory()->create();
                Auth::login($user);
            }

        } else {
            return back()->withErrors(['password' => 'The password was wrong!']);
        }

        return redirect('/');
    }
}
