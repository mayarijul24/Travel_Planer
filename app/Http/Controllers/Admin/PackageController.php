<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,png,jpeg',
            'cost' => 'required|numeric',
            'details' => 'required'
        ]);

        $imageName = time().'.'.$request->photo->extension();
        $request->photo->move(public_path('uploads/packages'), $imageName);

        Package::create([
            'photo' => $imageName,
            'cost' => $request->cost,
            'details' => $request->details
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Package Added Successfully');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'photo' => 'image|mimes:jpg,png,jpeg',
            'cost' => 'required|numeric',
            'details' => 'required'
        ]);

        $package = Package::findOrFail($id);

        if ($request->hasFile('photo')) {

            $imageName = time().'.'.$request->photo->extension();
            $request->photo->move(public_path('uploads/packages'), $imageName);

            // Delete old photo
            if (file_exists(public_path('uploads/packages/'.$package->photo))) {
                unlink(public_path('uploads/packages/'.$package->photo));
            }

            $package->photo = $imageName;
        }

        $package->cost = $request->cost;
        $package->details = $request->details;
        $package->save();

        return redirect()->route('admin.packages.index')->with('success', 'Package Updated Successfully');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);

        if (file_exists(public_path('uploads/packages/'.$package->photo))) {
            unlink(public_path('uploads/packages/'.$package->photo));
        }

        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Package Deleted Successfully');
    }
}
