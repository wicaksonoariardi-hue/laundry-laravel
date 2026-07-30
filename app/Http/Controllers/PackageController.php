<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Menampilkan daftar paket laundry.
     */
    public function index()
    {
        $packages = Package::latest()->get();

        return view('packages.index', compact('packages'));
    }

    /**
     * Menampilkan form tambah paket.
     */
    public function create()
    {
        return view('packages.create');
    }

    /**
     * Menyimpan data paket.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:100',
            'jenis'      => 'required|in:Kiloan,Satuan',
            'harga'      => 'required|numeric|min:0',
        ]);

        Package::create([
            'nama_paket' => $request->nama_paket,
            'jenis'      => $request->jenis,
            'harga'      => $request->harga,
        ]);

        return redirect()
            ->route('packages.index')
            ->with('success', 'Data paket berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit paket.
     */
    public function edit(Package $package)
    {
        return view('packages.edit', compact('package'));
    }

    /**
     * Memperbarui data paket.
     */
    public function update(Request $request, Package $package)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:100',
            'jenis'      => 'required|in:Kiloan,Satuan',
            'harga'      => 'required|numeric|min:0',
        ]);

        $package->update([
            'nama_paket' => $request->nama_paket,
            'jenis'      => $request->jenis,
            'harga'      => $request->harga,
        ]);

        return redirect()
            ->route('packages.index')
            ->with('success', 'Data paket berhasil diperbarui.');
    }

    /**
     * Menghapus data paket.
     */
    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()
            ->route('packages.index')
            ->with('success', 'Data paket berhasil dihapus.');
    }
}