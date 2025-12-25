@extends('admin.layout')

@section('content')
<div class="index-container">
<h2>Destinations</h2>

<a href="{{ route('admin.destinations.create') }}" class="btn btn-primary">+ Add New</a>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif
<div class="container">
    <table>
        <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Image</th>
        <th>Price</th>
        <th>Duration</th>
        <th>Link</th>
        <th>Action</th>
    </tr>

    @foreach($destinations as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->name }}</td>
        <td><img src="{{ asset($d->image) }}" width="80"></td>
        <td>{{ $d->price }} BDT</td>
        <td>{{ $d->duration }}</td>
        <td>{{ $d->link }}</td>

        <td>
           <a href="{{ route('admin.destinations.edit', $d->id) }}" class="edit-btn">Edit</a>

            <form action="{{ route('admin.destinations.destroy', $d->id) }}" method="POST" style="display:inline;">
             @csrf
             @method('DELETE')
            <button type="submit" class="delete-btn" onclick="return confirm('Delete?')">Delete</button>
            </form>
        </td>

    </tr>
    @endforeach
    </table>
</div>

{{ $destinations->links() }}
</div>
@endsection
