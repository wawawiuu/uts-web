@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Tambah Produk Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name">Nama Produk</label>
            <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="description">Deskripsi</label>
            <textarea class="form-control" name="description" id="description">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="price">Harga</label>
            <input type="number" step="0.01" class="form-control" name="price" id="price" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label for="stock">Stok</label>
            <input type="number" class="form-control" name="stock" id="stock" value="{{ old('stock') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
