@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="text-center mb-3 fw-bold">Login Admin Gudang</h4>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-brown w-100">Login</button>
            </form>
            <p class="text-center mt-3">
                <a href="{{ route('register') }}">Buat akun baru</a> | 
                <a href="{{ route('password.request') }}">Lupa password?</a>
            </p>
        </div>
    </div>
</div>
@endsection
