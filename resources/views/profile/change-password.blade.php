@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Ubah Password</h1>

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
