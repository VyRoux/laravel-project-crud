@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6 dark:text-white">Edit Mahasiswa</h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" 
          class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- NIM -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIM *</label>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" 
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @error('nim')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Jurusan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jurusan *</label>
                <select name="jurusan" class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Pilih Jurusan</option>
                    @foreach(['Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Manajemen', 'Akuntansi'] as $jur)
                        <option value="{{ $jur }}" {{ old('jurusan', $mahasiswa->jurusan) == $jur ? 'selected' : '' }}>
                            {{ $jur }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Telepon -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $mahasiswa->telepon) }}"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" 
                       value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('Y-m-d') : '') }}"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Kelamin</label>
                <div class="flex gap-4 mt-2">
                    <label class="flex items-center">
                        <input type="radio" name="jenis_kelamin" value="L" 
                               {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'L' ? 'checked' : '' }} class="mr-2">
                        <span class="dark:text-white">Laki-laki</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="jenis_kelamin" value="P" 
                               {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'P' ? 'checked' : '' }} class="mr-2">
                        <span class="dark:text-white">Perempuan</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Alamat -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat</label>
            <textarea name="alamat" rows="3"
                      class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="flex-1 bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600 transition">
                Update
            </button>
            <a href="{{ route('mahasiswa.index') }}" class="flex-1 bg-gray-300 text-center py-2 rounded-lg hover:bg-gray-400 dark:bg-gray-700 dark:text-white transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection