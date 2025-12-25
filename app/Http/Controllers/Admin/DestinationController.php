<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::latest()->paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'price'     => 'required|numeric',
            'duration'  => 'required|string|max:255',
            'link'      => 'required|string',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = ('images/') . $request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
        }

        Destination::create([
            'name'      => $request->name,
            'image'     => $imageName,
            'price'     => $request->price,
            'duration'  => $request->duration,
            'link'      => $request->link,
        ]);

        return redirect()->route('admin.destinations.index')
                         ->with('success', 'Destination added successfully!');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'price'     => 'required|numeric',
            'duration'  => 'required|string|max:255',
            'link'      => 'required|string',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        $imageName = $destination->image;

        if ($request->hasFile('image')) {
            if ($imageName && file_exists(public_path("images/" . $imageName))) {
                unlink(public_path("images/" . $imageName));
            }

            $imageName = ('images/') . $request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
        }

        $destination->update([
            'name'      => $request->name,
            'image'     => $imageName,
            'price'     => $request->price,
            'duration'  => $request->duration,
            'link'      => $request->link,
        ]);

        return redirect()->route('admin.destinations.index')
                         ->with('success', 'Destination updated successfully!');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->image && file_exists(public_path("images/" . $destination->image))) {
            unlink(public_path("images/" . $destination->image));
        }

        $destination->delete();

        return redirect()->route('admin.destinations.index')
                         ->with('success', 'Destination deleted successfully!');
    }

    public function showDestinations()
    {
        $destinations = Destination::latest()->get();
        return view('destinations', compact('destinations'));
    }
}
