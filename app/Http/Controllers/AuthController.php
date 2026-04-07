<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use Illuminate\Validation\ValidationException as ValidationValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function  register(RegisterRequest $request)
    {
        //validates input from user
        //insert into table
        //login
    $validated = $request->validated();
    $validated['password'] = Hash::make($validated['password']);
     $user =  User::create($validated);
     //Auth class is used to handle authentication in laravel and it has a method called login to login the user and it takes the user object as a parameter and it will create a session for the user and store the user id in the session and it will also generate a token for the user to use it in future requests to access protected routes has the session id and the token in the header of the request to access protected routes
     Auth::login($user);
     return redirect()->route('persons.index');
    }

    public function login(LoginRequest $request)
    {
        $validated = $request->validated();
       if(Auth::attempt($validated))
        {
            $request->session()->regenerate();
            return redirect()->route('persons.index')->with('success', 'Logged in successfully');
        }
        throw ValidationValidationException::withMessages([
            'credintials' => 'Your provided credentials do not match our records.',
        ]);


        // $credentials = $request->validated();

        // if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();
        //     return redirect()->route('orders.index')->with('success', 'Logged in successfully');
        // }

        // return back()->withErrors([
        //     'email' => 'The provided credentials do not match our records.',
        // ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        //we invalidate the session to prevent session fixation attacks and we regenerate the token to prevent CSRF attacks and we redirect the user to the home page after logging out

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        return redirect('/');
    }

}
