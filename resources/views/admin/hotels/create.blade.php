@extends('admin.layout')

@section('content')
<div class="signup-container">
<h2>Add New Hotel</h2>

<form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Photo:</label>
    <input type="file" name="photo" required>

    <label>Cost:</label>
    <input type="number" name="cost" class="form-control" required>

    <label>Details:</label>
    <textarea name="details" rows="4" class="form-control" required></textarea>

    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>
@endsection
