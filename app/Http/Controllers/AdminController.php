<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Menampilkan daftar semua admin.
     */
    public function index()
    {
        $admins = Admin::latest()->paginate(10);
        return view('kelolaAdmin.index', compact('admins'));
    }

    /**
     * Menampilkan form untuk membuat admin baru.
     */
    public function create()
    {
        return view('kelolaAdmin.create');
    }

    /**
     * Menyimpan admin baru ke database.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins',
            'email'    => 'required|string|email|max:255|unique:admins',
            'pass'     => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->route('kelolaAdmin.create')
                        ->withErrors($validator)
                        ->withInput();
        }

        Admin::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'email'    => $request->email,
            'pass'     => Hash::make($request->pass),
        ]);

        return redirect()->route('kelolaAdmin.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit admin.
     */
    public function edit(Admin $admin)
    {
        return view('kelolaAdmin.edit', compact('admin'));
    }

    /**
     * Memperbarui data admin di database.
     */
    public function update(Request $request, Admin $admin)
    {
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id_admin . ',id_admin',
            'email'    => 'required|string|email|max:255|unique:admins,email,' . $admin->id_admin . ',id_admin',
            'pass'     => 'nullable|string|min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->route('kelolaAdmin.edit', $admin->id_admin)
                        ->withErrors($validator)
                        ->withInput();
        }

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
        ];

        // Hanya update password jika diisi
        if ($request->filled('pass')) {
            $data['pass'] = Hash::make($request->pass);
        }

        $admin->update($data);

        return redirect()->route('kelolaAdmin.index')->with('success', 'Admin berhasil diperbarui.');
    }

    /**
     * Menghapus admin dari database.
     */
    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->route('kelolaAdmin.index')->with('success', 'Admin berhasil dihapus.');
    }
}