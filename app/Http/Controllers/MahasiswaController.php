<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Silakan login!');
        }
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa ditambahkan!');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Silakan login!');
        }
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa diupdate!');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }

        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa dihapus!');
    }

    // TRASH METHODS UNTUK MAHASISWA
    public function trash()
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Silakan login!');
        }
        
        $mahasiswas = Mahasiswa::onlyTrashed()->get();
        return view('mahasiswa.trash', compact('mahasiswas'));
    }

    public function restore($id)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }
        
        Mahasiswa::withTrashed()->find($id)->restore();
        return redirect()->route('mahasiswa.trash')->with('success', 'Mahasiswa direstore!');
    }

    public function forceDelete($id)
    {
        if (!session('admin')) {
            return redirect('login')->with('error', 'Unauthorized!');
        }
        
        Mahasiswa::withTrashed()->find($id)->forceDelete();
        return redirect()->route('mahasiswa.trash')->with('success', 'Mahasiswa dihapus permanen!');
    }
}