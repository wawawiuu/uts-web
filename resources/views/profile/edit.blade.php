@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Edit Profil</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}">
        </div>
    </form>

    <hr>

    <h2>Ubah Password</h2>
    <form action="{{ route('profile.change-password.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Password Lama</label>
            <input type="password" name="current_password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Password Baru</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <button type="submit" class="btn btn-warning">Ubah Password</button>
    </form>
</div>
@endsection
