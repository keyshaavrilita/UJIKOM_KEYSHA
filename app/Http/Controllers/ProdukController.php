<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\JenisProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::all();
        return view('Produk.index', compact('produks'));
    }

    public function create()
    {
        $jenisproduks = JenisProduk::all();
        return view('Produk.create', compact('jenisproduks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NamaProduk' => 'required',
            'JenisID' => 'required|exists:jenisproduks,id',
            'Harga' => 'required|numeric',
            'Stok' => 'required|integer',
            'Foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        // Upload foto jika ada
        if ($request->hasFile('Foto')) {
            $file = $request->file('Foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/produk', $filename);
            $data['Foto'] = $filename;
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Produk $produk)
    {
        $jenisproduks = JenisProduk::all();
        return view('Produk.edit', compact('produk', 'jenisproduks'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'NamaProduk' => 'required',
            'JenisID' => 'required|exists:jenisproduks,id',
            'Harga' => 'required|numeric',
            'Stok' => 'required|integer',
            'Foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        // Jika upload foto baru
        if ($request->hasFile('Foto')) {

            // hapus foto lama jika ada
            if ($produk->Foto && Storage::exists('public/produk/' . $produk->Foto)) {
                Storage::exists('public' . $produk->Foto);
            }

            // simpan foto baru
            $file = $request->file('Foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public', $filename);
            $data['Foto'] = $filename;
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Produk $produk)
    {
        // hapus foto juga
        if ($produk->Foto && Storage::exists('public' . $produk->Foto)) {
            Storage::delete('public' . $produk->Foto);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
