<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request) {
        $fields = $request->validate([
            'username' => ['required', 'min:5', 'max:20'],
            'name' => ['required', 'min:5', 'max:50'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:5', 'max:20'],
            'con_password' => ['required', 'same:password']
        ], [
            'con_password.required' => 'The confirm password field is required.',
            'con_password.same' => 'The confirm password must match the password.'
        ]);

        unset($fields['con_password']);
        $fields['password'] = bcrypt($fields['password']);
        $user = User::create($fields);
        auth()->login($user);
        return redirect('/login');
    }

    public function login(Request $request) {
        $fields = $request->validate([
            'login_username' => 'required',
            'login_password' => 'required'
        ],[
            'login_username.required' => 'The username is required',
            'login_password.required' => 'The password is required'
        ]);

        if (auth()->attempt(['username' => $fields['login_username'], 'password' => $fields['login_password']])) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors([
            'login_failed' => 'The provided credentials are incorrect.'
        ])->withInput();
    }

    public function logout() {
        auth()->logout();
        return redirect('/');
    }
}
