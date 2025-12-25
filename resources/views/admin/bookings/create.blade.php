@extends('admin.layout')

@section('content')
<div class="signup-container">
<h2>Create Booking</h2>

<form action="{{ route('admin.bookings.store') }}" method="POST">
    @csrf

    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Phone:</label>
    <input type="text" name="phone" required>

    <label>Destination:</label>
    <input type="text" name="destination" required>

    <label>Date:</label>
    <input type="date" name="date" required>

    <label>Persons:</label>
    <input type="number" name="persons" required>

    <label>Message:</label>
    <textarea name="message" rows="4"></textarea>

    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>
@endsection
