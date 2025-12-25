@extends('admin.layout')

@section('content')
<div class="signup-container">
<h2>Edit Package</h2>

<form action="{{ route('admin.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Current Photo:</label>
    <img src="{{ asset('uploads/packages/'.$package->photo) }}" width="120">

    <label>Change Photo:</label>
    <input type="file" name="photo">

    <label>Cost:</label>
    <input type="number" name="cost" value="{{ $package->cost }}" required>
    <label>Details:</label>
    <textarea name="details" rows="4" required>{{ $package->details }}</textarea>

    <button class="btn btn-success">Update</button>
</form>
</div>
@endsection
