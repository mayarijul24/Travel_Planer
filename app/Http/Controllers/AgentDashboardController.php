<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentDashboardController extends Controller
{
    public function dashboard(){
        return view('agent.dashboard');
    }

    public function uploadRoom(Request $request){
        $request->validate(['photo'=>'required|image']);

        $image = $request->photo->store('agent_rooms','public');

        return back()->with('success','Room photo uploaded!');
    }

    public function uploadPackage(Request $request){
        $request->validate(['photo'=>'required|image']);

        $image = $request->photo->store('agent_packages','public');

        return back()->with('success','Package photo uploaded!');
    }
}
