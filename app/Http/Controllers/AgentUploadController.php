<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Package;

class AgentUploadController extends Controller
{
    public function uploadRoom(Request $request)
    {
        $request->validate([
            'photo' => 'required|image',
            'cost' => 'required|numeric',
            'details' => 'required',
        ]);

        $image = $request->file('photo');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/hotels'), $imageName);

        Hotel::create([
            'photo' => $imageName,
            'cost' => $request->cost,
            'details' => $request->details,
        ]);

        return back()->with('success', 'Room Uploaded Successfully!');
    }

    public function uploadPackage(Request $request)
    {
        $request->validate([
            'photo' => 'required|image',
            'cost' => 'required|numeric',
            'details' => 'required',
        ]);

        $image = $request->file('photo');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/packages'), $imageName);

        Package::create([
            'photo' => $imageName,
            'cost' => $request->cost,
            'details' => $request->details,
        ]);

        return back()->with('success', 'Package Uploaded Successfully!');
    }
}
