@extends('admin.layout')

@section('content')
<div class="signup-container">
<h2>Add New Package</h2>

<form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Photo:</label>
    <input type="file" name="photo" required>

    <label>Cost:</label>
    <input type="number" name="cost" required>

    <label>Details:</label>
    <textarea name="details" rows="4" required></textarea>

    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>
@endsection
