<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::all();
        return view('admin.hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,png,jpeg',
            'cost' => 'required|numeric',
            'details' => 'required'
        ]);

        $imageName = time().'.'.$request->photo->extension();
        $request->photo->move(public_path('uploads/hotels'), $imageName);

        Hotel::create([
            'photo' => $imageName,
            'cost' => $request->cost,
            'details' => $request->details
        ]);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel Added Successfully');
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'photo' => 'image|mimes:jpg,png,jpeg',
            'cost' => 'required|numeric',
            'details' => 'required'
        ]);

        $hotel = Hotel::findOrFail($id);

        if ($request->hasFile('photo')) {
            $imageName = time().'.'.$request->photo->extension();
            $request->photo->move(public_path('uploads/hotels'), $imageName);

            if (file_exists(public_path('uploads/hotels/'.$hotel->photo))) {
                unlink(public_path('uploads/hotels/'.$hotel->photo));
            }

            $hotel->photo = $imageName;
        }

        $hotel->cost = $request->cost;
        $hotel->details = $request->details;
        $hotel->save();

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel Updated Successfully');
    }

    public function destroy($id)
    {
        $hotel = Hotel::findOrFail($id);

        if (file_exists(public_path('uploads/hotels/'.$hotel->photo))) {
            unlink(public_path('uploads/hotels/'.$hotel->photo));
        }

        $hotel->delete();

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel Deleted Successfully');
    }
}
