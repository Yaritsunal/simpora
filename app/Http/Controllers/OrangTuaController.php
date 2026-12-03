<?php

namespace App\Http\Controllers;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    public function index()
    {
        $orangTuas = OrangTua::with('user')->get();

        return view('orang_tua.index', compact('orangTuas'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();

        return view('orang_tua.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        OrangTua::create($request->only([
            'user_id', 'nama', 'no_hp'
        ]));

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil ditambahkan.');
    }

    public function edit(OrangTua $orang_tua)
    {
        $users = User::orderBy('name')->get();

        return view('orang_tua.edit', compact('orang_tua', 'users'));
    }

    public function update(Request $request, OrangTua $orang_tua)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $orang_tua->update($request->only([
            'user_id', 'nama', 'no_hp'
        ]));

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil diperbarui.');
    }

    public function destroy(OrangTua $orang_tua)
    {
        $orang_tua->delete();

        return redirect()->route('orang-tua.index')
            ->with('success', 'Data orang tua berhasil dihapus.');
    }
}