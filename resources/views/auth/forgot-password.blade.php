@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="text-center mb-3 fw-bold">Lupa Password</h4>
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <button class="btn btn-brown w-100">Kirim Link Reset</button>
            </form>
        </div>
    </div>
</div>
@endsection
