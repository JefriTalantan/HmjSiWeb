<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Pastikan ini ada

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::latest()->paginate(10);

        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50|unique:anggotas,nim',
            'jabatan' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        Anggota::create($validated);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Anggota $anggota) // <-- Diperbaiki
    {
        return view('anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggota) // <-- Diperbaiki
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota) // <-- Diperbaiki
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50|unique:anggotas,nim,'.$anggota->id,
            'jabatan' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $validated['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        $anggota->update($validated);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    /**
     * Hapus data Anggota dan file foto terkait.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // 1. Temukan anggota secara manual. Jika ID tidak ada, Laravel akan melempar 404.
        $anggota = Anggota::findOrFail($id);

        // 2. Cek dan hapus foto
        if ($anggota->foto) {
            Storage::disk('public')->delete($anggota->foto);
        }

        // 3. Hapus record dari database
        $anggota->delete();

        // 4. Redirect dengan pesan sukses
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
