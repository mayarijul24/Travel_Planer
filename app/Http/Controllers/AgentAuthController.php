<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AgentAuthController extends Controller
{
    public function showRegister(){
        return view('agent.register');
    }

    public function register(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:agents',
            'password'=>'required|min:6'
        ]);

        Agent::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        return redirect()->route('agent.login')->with('success','Registration successful!');
    }

    public function showLogin(){
        return view('agent.login');
    }

    public function login(Request $request){
        $credentials = $request->only('email', 'password');

        if(Auth::guard('agent')->attempt($credentials)){
            return redirect()->route('agent.dashboard');
        }

        return back()->with('error','Invalid credentials');
    }
}
