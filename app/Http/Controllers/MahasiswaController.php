<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with(['user', 'orangTua'])
            ->latest()
            ->get();

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $orangTuas = OrangTua::orderBy('nama')->get();

        return view('mahasiswa.create', compact('users', 'orangTuas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'orang_tua_id' => 'nullable|exists:orang_tuas,id',
            'nim' => 'required|unique:mahasiswas,nim',
            'program_studi' => 'required|string|max:255',
            'angkatan' => 'required|string|max:10',
            'semester' => 'nullable|integer|min:1|max:14',
        ]);

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $users = User::orderBy('name')->get();
        $orangTuas = OrangTua::orderBy('nama')->get();

        return view('mahasiswa.edit', compact(
            'mahasiswa',
            'users',
            'orangTuas'
        ));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'orang_tua_id' => 'nullable|exists:orang_tuas,id',
            'nim' => [
                'required',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id),
            ],
            'program_studi' => 'required|string|max:255',
            'angkatan' => 'required|string|max:10',
            'semester' => 'nullable|integer|min:1|max:14',
        ]);

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}