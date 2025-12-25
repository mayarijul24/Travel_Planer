@extends('admin.layout')

@section('content')

<div class="index-container">
<h2>User List</h2>

<a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Add New User</a>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif
<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            <a href="{{ route('admin.users.edit', $user->id) }}" class="edit-btn">Edit</a>

            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn" onclick="return confirm('Delete this user?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
</div>

</div>
@endsection
