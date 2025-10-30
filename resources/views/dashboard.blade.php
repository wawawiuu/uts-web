@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <h1 class="text-brown-700">🏠 Dashboard Admin Gudang</h1>
    <p class="mt-3">Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="mt-4">
        <a href="{{ route('profile') }}" class="btn btn-outline-secondary">Profil Saya</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Kelola Produk</a>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection
