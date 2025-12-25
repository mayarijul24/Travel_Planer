@extends('admin.layout')

@section('content')
<div class="signup-container">
<h2>Edit Booking</h2>

<form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $booking->name }}" required>

    <label>Email:</label>
    <input type="email" name="email" value="{{ $booking->email }}" required>

    <label>Phone:</label>
    <input type="text" name="phone" value="{{ $booking->phone }}" required>

    <label>Destination:</label>
    <input type="text" name="destination" value="{{ $booking->destination }}" required>

    <label>Date:</label>
    <input type="date" name="date" value="{{ $booking->date }}" required>

    <label>Persons:</label>
    <input type="number" name="persons" value="{{ $booking->persons }}" required>

    <label>Message:</label>
    <textarea name="message" rows="4">{{ $booking->message }}</textarea>

    <button class="btn btn-success">Update</button>
</form>
</div>
@endsection
