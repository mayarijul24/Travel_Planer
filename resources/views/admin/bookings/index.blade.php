@extends('admin.layout')

@section('content')
<div class="index-container">
<h2>Tour Bookings</h2>

<a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">+ Create New Booking</a>
<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Destination</th>
        <th>Date</th>
        <th>Persons</th>
        <th>Message</th>
        <th>Action</th>
    </tr>

    @foreach($bookings as $b)
    <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->name }}</td>
        <td>{{ $b->email }}</td>
        <td>{{ $b->phone }}</td>
        <td>{{ $b->destination }}</td>
        <td>{{ $b->date }}</td>
        <td>{{ $b->persons }}</td>
        <td>{{ $b->message }}</td>
        <td>
            <a href="{{ route('admin.bookings.edit', $b->id) }}" class="edit-btn">Edit</a>

            <form action="{{ route('admin.bookings.destroy', $b->id) }}" method="POST" style="display:inline;">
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