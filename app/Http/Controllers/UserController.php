<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
     public function Showlogin(){
        return view('Auth.login');
    }

    public function login(Request $request){
        $email= $request->email;
        $pass = $request->password;

        if(Auth::attempt(['email'=>$email,'password'=>$pass])){
            if(Auth::user()->role == 0){
                return redirect('/');
            }else{
                return redirect('/dashboard');
            }
        }else{
            return redirect('/login');
        }
    }

    public function ShowRegister(){
        return view('Auth.register');
    }

    public function register(Request $request){
        $input = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password'=> 'required|min:4'
        ]);

        $input['password'] = Hash::make($request->password);

        $register = User::create($input);

        if($register){
            return redirect('/login');
        }
    }

    public function renderDashboard(){
        if(Auth::user()->role == 0){
            return redirect('/');
        }
        return view('page.dashboard');
    }
}
