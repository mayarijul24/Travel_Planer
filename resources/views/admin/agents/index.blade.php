@extends('admin.layout')

@section('content')
<div class="index-container">
<h2>Agents List</h2>

<a href="{{ route('admin.agents.create') }}" class="btn btn-primary">+ Add New Agent</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif
<div class="container">
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    @foreach($agents as $agent)
    <tr>
        <td>{{ $agent->id }}</td>
        <td>{{ $agent->name }}</td>
        <td>{{ $agent->email }}</td>
        <td>
            <a href="{{ route('admin.agents.edit', $agent->id) }}" class="edit-btn">Edit</a>

            <form action="{{ route('admin.agents.destroy', $agent->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn" onclick="return confirm('Delete this Agent?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
    </div>
</table>
</div>
@endsection
