@extends('admin.layout')

@section('content')
<div class="signup-container">

<h2>Edit Agent</h2>

<form action="{{ route('admin.agents.update', $agent->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ $agent->name }}">

    <label>Email</label>
    <input type="email" name="email" value="{{ $agent->email }}">

    <label>New Password (optional)</label>
    <input type="password" name="password">

    <button type="submit">Update</button>
</form>
</div>
@endsection
