@extends('admin.layout')

@section('content')
<div class="signup-container">
    <h2>Edit Destination</h2>

    <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $destination->name }}" required>

        <label>Current Image</label>
        @if($destination->image)
            <img src="{{ asset($destination->image) }}" width="120" alt="Current Image">
        @endif

        <label>Change Image</label>
        <input type="file" name="image" accept="image/*" onchange="previewImage(event, 'previewEdit')">

        <img id="previewEdit" style="display:none; margin-top:10px;" width="120">

        <label>Price</label>
        <input type="number" name="price" value="{{ $destination->price }}" required>

        <label>Duration</label>
        <input type="text" name="duration" value="{{ $destination->duration }}" required>

        <label>Link</label>
        <input type="url/#" name="link" value="{{ $destination->link }}" required>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<script>
function previewImage(event, id) {
    let output = document.getElementById(id);
    output.src = URL.createObjectURL(event.target.files[0]);
    output.style.display = "block";
}
</script>
@endsection
