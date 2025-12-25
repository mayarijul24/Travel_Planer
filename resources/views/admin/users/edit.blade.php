@extends('admin.layout')

@section('content')
<div class="signup-container">

<h2>Edit User</h2>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ $user->name }}">

    <label>Email</label>
    <input type="email" name="email" value="{{ $user->email }}">

    <label>Password (Leave blank to keep same)</label>
    <input type="password" name="password">

    <button type="submit">Update</button>
</form>
</div>
@endsection