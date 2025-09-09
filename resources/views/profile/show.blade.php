@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container mt-4">
    <h2>Profil</h2>
    <p><strong>Nama:</strong> {{ $profile->user->name }}</p>
    <p><strong>Telepon:</strong> {{ $profile->phone }}</p>
    <p><strong>Alamat:</strong> {{ $profile->address }}</p>
    <p><strong>Tanggal Lahir:</strong> {{ $profile->birthdate }}</p>
    <a href="{{ route('profile.edit', $profile->id) }}" class="btn btn-primary">Edit Profil</a>
</div>
@endsection
