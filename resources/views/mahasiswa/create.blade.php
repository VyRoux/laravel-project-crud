@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="max-w-2xl mx-auto" x-data="{ 
    nim: '', 
    nama: '', 
    jurusan: '',
    email: '',
    telepon: '',
    alamat: '',
    tanggal_lahir: '',
    jenis_kelamin: '',
    errors: {},
    validate() {
        this.errors = {};
        if (!this.nim) this.errors.nim = 'NIM wajib diisi';
        if (!this.nama) this.errors.nama = 'Nama wajib diisi';
        if (!this.jurusan) this.errors.jurusan = 'Jurusan wajib dipilih';
        return Object.keys(this.errors).length === 0;
    }
}">
    <h1 class="text-2xl font-bold mb-6 dark:text-white">Tambah Mahasiswa</h1>

    <form action="{{ route('mahasiswa.store') }}" method="POST" @submit.prevent="if(validate()) $el.submit()" 
          class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- NIM -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIM *</label>
                <input type="text" name="nim" x-model="nim" 
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       :class="{ 'border-red-500': errors.nim }">
                <p x-show="errors.nim" x-text="errors.nim" class="text-red-500 text-sm mt-1"></p>
                @error('nim')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" x-model="nama"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       :class="{ 'border-red-500': errors.nama }">
                <p x-show="errors.nama" x-text="errors.nama" class="text-red-500 text-sm mt-1"></p>
            </div>

            <!-- Jurusan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jurusan *</label>
                <select name="jurusan" x-model="jurusan"
                        class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                        :class="{ 'border-red-500': errors.jurusan }">
                    <option value="">Pilih Jurusan</option>
                    <option value="Informatika">Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Komputer">Teknik Komputer</option>
                    <option value="Manajemen">Manajemen</option>
                    <option value="Akuntansi">Akuntansi</option>
                </select>
                <p x-show="errors.jurusan" x-text="errors.jurusan" class="text-red-500 text-sm mt-1"></p>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email" x-model="email"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Telepon -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telepon</label>
                <input type="text" name="telepon" x-model="telepon"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" x-model="tanggal_lahir"
                       class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Kelamin</label>
                <div class="flex gap-4 mt-2">
                    <label class="flex items-center">
                        <input type="radio" name="jenis_kelamin" value="L" x-model="jenis_kelamin" class="mr-2">
                        <span class="dark:text-white">Laki-laki</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="jenis_kelamin" value="P" x-model="jenis_kelamin" class="mr-2">
                        <span class="dark:text-white">Perempuan</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Alamat -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat</label>
            <textarea name="alamat" x-model="alamat" rows="3"
                      class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                Simpan
            </button>
            <a href="{{ route('mahasiswa.index') }}" class="flex-1 bg-gray-300 text-center py-2 rounded-lg hover:bg-gray-400 dark:bg-gray-700 dark:text-white transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection