@extends('layouts.app')

@section('title', 'Create Profile')

@section('content')
<div class="container mt-4">
    <h3>Create Profile</h3>
    <form action="{{ route('profile.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Birthdate</label>
            <input type="date" name="birthdate" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
