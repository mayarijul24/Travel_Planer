@extends('admin.layout')

@section('content')
<div class="index-container">
<h2>Hotels</h2>

<a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">+ Add New Hotel</a>
<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Photo</th>
        <th>Cost</th>
        <th>Details</th>
        <th>Action</th>
    </tr>

    @foreach($hotels as $h)
    <tr>
        <td>{{ $h->id }}</td>
        <td>
            <img src="{{ asset('uploads/hotels/'.$h->photo) }}" width="80">
        </td>
        <td>{{ $h->cost }}</td>
        <td>{{ $h->details }}</td>
        <td>
            <a href="{{ route('admin.hotels.edit', $h->id) }}" class="edit-btn">Edit</a>

            <form action="{{ route('admin.hotels.destroy', $h->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                 <button type="submit" class="delete-btn" onclick="return confirm('Delete this hotel?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</div>
</table>
</div>
@endsection
