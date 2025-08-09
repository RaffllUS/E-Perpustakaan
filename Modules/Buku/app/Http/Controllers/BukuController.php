<?php

namespace Modules\Buku\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Buku\App\Models\Buku as buku;
use Illuminate\Support\Facades\File; // Kita akan gunakan File facade


class BukuController extends Controller
{ /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = buku::query();
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('judul_buku', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%");
        }
        $books = $query->latest()->paginate(10);
        return view('buku::index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'jumlah_stok'  => 'required|integer|min:0',
            'lokasi_rak'   => 'required|string|max:100',
            'kategori'     => 'required|string|max:100',
            'cover_buku'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('cover_buku')) {
            $file = $request->file('cover_buku');
            // Buat nama file unik
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Tentukan path tujuan
            $destinationPath = storage_path('app/public/covers');

            // Pindahkan file ke path tujuan
            $file->move($destinationPath, $fileName);
            
            $validated['cover_buku'] = $fileName;
        }

        buku::create($validated);

        return redirect()->route('buku::index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(buku $book)
    {
        return view('buku::edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, buku $book)
    {
        $validated = $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'jumlah_stok'  => 'required|integer|min:0',
            'lokasi_rak'   => 'required|string|max:100',
            'kategori'     => 'required|string|max:100',
            'cover_buku'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('cover_buku')) {
            // Hapus gambar lama jika ada
            $oldImagePath = storage_path('app/public/covers/' . $book->cover_buku);
            if ($book->cover_buku && File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            $file = $request->file('cover_buku');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $destinationPath = storage_path('app/public/covers');
            $file->move($destinationPath, $fileName);
            $validated['cover_buku'] = $fileName;
        }

        $book->update($validated);

        return redirect()->route('buku::index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(buku $book)
    {
        $imagePath = storage_path('app/public/covers/' . $book->cover_buku);
        if ($book->cover_buku && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $book->delete();

        return redirect()->route('buku::index')->with('success', 'Buku berhasil dihapus!');
    }
}
