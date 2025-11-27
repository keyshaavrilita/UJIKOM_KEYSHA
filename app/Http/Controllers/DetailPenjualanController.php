<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    public function index()
    {
        $detailpenjualans = DetailPenjualan::with(['penjualan', 'produk'])->get();
        return view('detailpenjualan.index', compact('detailpenjualans'));
    }

    public function create()
    {
        $penjualans = Penjualan::all();
        $produks = Produk::all();

        return view('detailpenjualan.create', compact('penjualans', 'produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'produk_id'    => 'required|exists:produks,id',
            'jumlah'       => 'required|numeric',
            'subtotal'     => 'required|numeric',
        ]);

        DetailPenjualan::create([
            'penjualan_id' => $request->penjualan_id,
            'produk_id'    => $request->produk_id,
            'jumlah'       => $request->jumlah,
            'subtotal'     => $produk->Harga * $jumlah,
        ]);

        return redirect()->route('detailpenjualan.index')
            ->with('success', 'Detail penjualan ditambahkan');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $pelanggans = Pelanggan::all();

        return view('Penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|numeric',
            'subtotal' => 'required|numeric',
        ]);

        $detail = DetailPenjualan::findOrFail($id);
        $detail->update($request->all());

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil diupdate');
    }


    public function destroy(DetailPenjualan $detailpenjualan)
    {
        $detailpenjualan->delete();

        return redirect()->route('detailpenjualan.index')
            ->with('success', 'Detail penjualan berhasil dihapus');
    }
}
