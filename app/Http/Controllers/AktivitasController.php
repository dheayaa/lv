<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    /**
     * Menampilkan daftar semua aktivitas (Halaman Index).
     */
    public function index() 
    {
        $data = Aktivitas::latest()->get();
        return view('aktivitas.index', compact('data'));
    }
    
    /**
     * Menampilkan formulir untuk membuat aktivitas baru.
     */
    public function create()
    {
        return view('aktivitas.create');
    }

    /**
     * Menyimpan aktivitas yang baru dibuat ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $validatedData['status'] = 'belum'; // Status default saat pertama kali dibuat
        
        $aktivitas = Aktivitas::create($validatedData);

        // Redirect ke halaman Index, bukan show, setelah store/update
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit untuk aktivitas tertentu.
     */
    public function edit($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }
    
    /**
     * Memperbarui aktivitas tertentu di database.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            // Status diambil dari request. Jika checkbox dicentang, nilainya 'selesai', jika tidak, 'belum'.
            'status' => 'nullable', 
        ]);
        
        // Cek apakah checkbox 'Selesai' dicentang (ada di request)
        $validatedData['status'] = $request->has('status') ? 'selesai' : 'belum';
        
        $aktivitas = Aktivitas::findOrfail($id);
        $aktivitas->update($validatedData);

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diperbarui.');
    }

    /**
     * Menghapus aktivitas tertentu dari database.
     */
    public function destroy($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus.');
    }

    /**
     * Menampilkan detail aktivitas tertentu.
     */
    public function show($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.show', compact('aktivitas'));
    }
}
