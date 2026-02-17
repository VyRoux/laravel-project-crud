@extends('layouts.app')

@section('title', 'Detail Mahasiswa - ' . $mahasiswa->nama)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('mahasiswa.index') }}" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-2xl font-bold dark:text-white">Detail Mahasiswa</h1>
        </div>
        
        @if(session('admin'))
            <div class="flex gap-2">
                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="flex items-center gap-2 px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus mahasiswa ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Mahasiswa Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-32"></div>
        
        <div class="px-8 pb-8">
            <div class="relative -mt-16 mb-6">
                <div class="w-32 h-32 bg-white dark:bg-gray-700 rounded-2xl shadow-lg flex items-center justify-center text-6xl">
                    {{ substr($mahasiswa->nama, 0, 1) }}
                </div>
            </div>
            
            <div class="space-y-6">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $mahasiswa->nama }}</h2>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300">
                        {{ $mahasiswa->nim }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Jurusan</p>
                        <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ $mahasiswa->jurusan }}</p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Jenis Kelamin</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ $mahasiswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($mahasiswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Email</p>
                        <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $mahasiswa->email ?: '-' }}</p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Telepon</p>
                        <p class="text-lg font-medium text-gray-900 dark:text-white">{{ $mahasiswa->telepon ?: '-' }}</p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Tanggal Lahir</p>
                        <p class="text-lg font-medium text-gray-900 dark:text-white">
                            {{ $mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('d F Y') : '-' }}
                        </p>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Alamat</p>
                    <p class="text-gray-900 dark:text-white leading-relaxed">
                        {{ $mahasiswa->alamat ?: 'Tidak ada alamat' }}
                    </p>
                </div>

                <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Dibuat: {{ $mahasiswa->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Diupdate: {{ $mahasiswa->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection