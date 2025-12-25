@extends('admin.layout')

@section('content')
<div class="index-container">
<h2>Packages</h2>

<a href="{{ route('admin.packages.create') }}" class="btn btn-primary">+ Add New Package</a>
<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Photo</th>
        <th>Cost</th>
        <th>Details</th>
        <th>Action</th>
    </tr>

    @foreach($packages as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td><img src="{{ asset('uploads/packages/'.$p->photo) }}" width="80"></td>
        <td>{{ $p->cost }}</td>
        <td>{{ $p->details }}</td>
        <td>
            <a href="{{ route('admin.packages.edit', $p->id) }}" class="edit-btn">Edit</a>

            <form action="{{ route('admin.packages.destroy', $p->id) }}" method="POST" style="display:inline;">
                @csrf 
                @method('DELETE')
                <button type="submit" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</div>
</table>
</div>
@endsection
