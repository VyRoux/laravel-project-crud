@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4 dark:text-white">Edit Produk</h1>

    <form action="{{ route('product.update', $product) }}" method="POST" class="bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block dark:text-gray-300 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
        </div>

        <div class="mb-4">
            <label class="block dark:text-gray-300 mb-1">Harga</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
        </div>

        <div class="mb-4">
            <label class="block dark:text-gray-300 mb-1">Deskripsi</label>
            
            <textarea name="description" rows="3" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-yellow-500 text-white py-2 rounded hover:bg-yellow-600">Update</button>
            <a href="/" class="flex-1 bg-gray-300 text-center py-2 rounded hover:bg-gray-400 dark:bg-gray-700 dark:text-white">Batal</a>
        </div>
    </form>
</div>
@endsection