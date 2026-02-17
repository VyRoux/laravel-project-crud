@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-lg w-full max-w-md border border-gray-200 dark:border-gray-700">
        
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-500 rounded-xl mx-auto mb-4 flex items-center justify-center">
                <span class="text-white font-bold text-2xl">P</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Login Admin</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Masuk untuk menjadi pengelola.</p>
        </div>

        @if (session('error'))
            <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 text-red-700 dark:text-red-300 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2 text-sm">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800" 
                        placeholder="Masukkan email" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2 text-sm">Password</label>
                <input type="password" name="password" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-800" 
                        placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 rounded-lg transition">
                Masuk
            </button>
        </form>

        <!-- <p class="text-center text-gray-500 dark:text-gray-400 text-sm mt-6">
            Default: admin@xampp.com / admin321
        </p> -->
    </div>
</div>
@endsection