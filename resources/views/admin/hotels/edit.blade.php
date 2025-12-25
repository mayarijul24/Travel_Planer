@extends('admin.layout')

@section('content')
<div class="signup-container">
<h2>Edit Hotel</h2>

<form action="{{ route('admin.hotels.update', $hotel->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Current Photo:</label>
    <img src="{{ asset('uploads/hotels/'.$hotel->photo) }}" width="120">
    <label>Change Photo:</label>
    <input type="file" name="photo">

    <label>Cost:</label>
    <input type="number" name="cost" value="{{ $hotel->cost }}" class="form-control" required>

    <label>Details:</label>
    <textarea name="details" rows="4" class="form-control" required>{{ $hotel->details }}</textarea>

    <button type="submit" class="btn btn-success">Update</button>
</form>
</div>
@endsection
