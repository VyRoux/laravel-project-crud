@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4 dark:text-white">Tambah Produk</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
        </div>
    @endif

    <form action="{{ route('product.store') }}" method="POST" class="bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf
        
        <div class="mb-4">
            <label class="block dark:text-gray-300 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
        </div>

        <div class="mb-4">
            <label class="block dark:text-gray-300 mb-1">Harga</label>
            <input type="number" name="price" value="{{ old('price') }}" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
        </div>

        <div class="mb-4">
            <label class="block dark:text-gray-300 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('description') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Simpan</button>
            <a href="/" class="flex-1 bg-gray-300 text-center py-2 rounded hover:bg-gray-400 dark:bg-gray-700 dark:text-white">Batal</a>
        </div>
    </form>
</div>
@endsection