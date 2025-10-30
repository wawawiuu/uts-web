@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Profil Saya</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <p>Nama: {{ $user->name }}</p>
    <p>Email: {{ $user->email }}</p>

    <a href="{{ route('profile.edit') }}" class="btn btn-primary mt-3">Ubah Profil / Password</a>
</div>
@endsection
