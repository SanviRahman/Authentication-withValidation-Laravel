<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //signup get
    public function signup()
    {
        return view('registration');
    }

    //login get
    public function login()
    {
        return view('login');
    }

    //sign up post
    public function signupcheck(Request $request)
    {
        $validation = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        $user = User::create([
            'name'     => $validation['name'],
            'email'    => $validation['email'],
            'password' => Hash::make($validation['password']),
            'usertype' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('login');

    }

    //login up post
    public function logincheck(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ])) {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('signup');
        }
    }

    //Dashboard
    public function userdashboard(){
        if(Auth::check()){
            if(Auth::user()->usertype=='admin'){
                return view('admin.dashboard');
            }else{
                return view('dashboard');
            }
        }
    }

     public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }

}
