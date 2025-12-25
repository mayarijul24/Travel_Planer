@extends('admin.layout')

@section('content')
<div class="signup-container">

<h2>Add New Agent</h2>

<form action="{{ route('admin.agents.store') }}" method="POST">
    @csrf

    <label>Name</label>
    <input type="text" name="name">

    <label>Email</label>
    <input type="email" name="email">

    <label>Password</label>
    <input type="password" name="password">

    <button type="submit">Save</button>
</form>
</div>
@endsection
