@extends('admin.layout')

@section('content')
<div class="signup-container">
    <h2>Add New Destination</h2>

    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Image</label>
        <input type="file" name="image" accept="image/*" onchange="previewImage(event, 'previewCreate')">

        <img id="previewCreate" style="display:none; margin:10px 0;" width="120">

        <label>Price</label>
        <input type="number" name="price" required>

        <label>Duration</label>
        <input type="text" name="duration" required>

        <label>Link</label>
        <input type="url/#" name="link" required>

        <button type="submit" class="btn btn-success">Save</button>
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
