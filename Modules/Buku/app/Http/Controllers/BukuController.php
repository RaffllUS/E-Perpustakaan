<?php

namespace Modules\Buku\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Buku\App\Models\Buku;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku dengan fitur pencarian dan filter.
     */
    public function index(Request $request)
    {
        $query = Buku::query();

        // Logika Pencarian
        if ($request->has('search') && $request->input('search') != '') {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('pengarang', 'like', "%{$search}%");
            });
        }

        // Logika Filter Kategori
        if ($request->has('kategori') && $request->input('kategori') != 'all') {
            $query->where('kategori', $request->input('kategori'));
        }

        $perPage = $request->input('per_page', 10);
        $buku = $query->latest()->paginate($perPage);

        if ($request->wantsJson()) {
            return response()->json($buku);
        }

        return view('buku::index', compact('buku'));
    }

    /**
     * Menampilkan halaman form untuk menambah buku baru.
     */
    public function create()
    {
        return view('buku::create');
    }

    /**
     * Menyimpan data buku baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul'         => 'required|string|max:255',
            'pengarang'     => 'required|string|max:255',
            'thn_terbit'    => 'required|integer|digits:4',
            'stok'          => 'required|integer|min:0',
            'lokasi_rak'    => 'required|string',
            'kategori'      => 'required|string',
            'cover_buku'    => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('cover_buku')) {
            $validatedData['cover_buku'] = $request->file('cover_buku')->store('public/covers');
        }

        Buku::create($validatedData);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman form untuk mengedit data buku.
     */
    public function edit(Buku $buku)
    {
        // DIUBAH: Mengirim variabel dengan nama 'buku' agar cocok dengan view
        return view('buku::edit', compact('buku'));
    }

    /**
     * Memperbarui data buku di database.
     */
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul'         => 'required|string|max:255',
            'pengarang'     => 'required|string|max:255',
            'thn_terbit'    => 'required|integer|digits:4',
            'stok'          => 'required|integer|min:0',
            'lokasi_rak'    => 'required|string',
            'kategori'      => 'required|string',
            'cover_buku'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('cover_buku')) {
            if ($buku->cover_buku) {
                Storage::delete($buku->cover_buku);
            }
            $validated['cover_buku'] = $request->file('cover_buku')->store('public/covers');
        }

        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus data buku dari database.
     */
    public function destroy(Buku $buku)
    {
        $buku->delete();
        return response()->json(['success' => true]);
    }
}
