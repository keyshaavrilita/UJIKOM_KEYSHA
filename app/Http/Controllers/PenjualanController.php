<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan')->get();
        return view('Penjualan.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produk = Produk::all();

        return view('Penjualan.create', compact('pelanggans', 'produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'produk_id' => 'required|array',
            'qty' => 'required|array',
            'diskon' => 'nullable|numeric',
            'tunai' => 'required|numeric',
        ]);

        $subtotal = 0;

        // hitung subtotal
        foreach ($request->produk_id as $key => $idProduk) {
            $produk = Produk::findOrFail($idProduk);
            $jumlah = $request->qty[$key];

            $subtotal += $produk->Harga * $jumlah;
        }

        // diskon persen
        $diskon = $request->diskon ?? 0;
        $potongan = ($diskon / 100) * $subtotal;

        $totalAkhir = $subtotal - $potongan;

        // hitung kembalian
        $tunai = $request->tunai;
        $kembalian = $tunai - $totalAkhir;

        // simpan penjualan
        $penjualan = Penjualan::create([
            'TanggalPenjualan' => $request->tanggalpenjualan ?? now(),
            'pelanggan_id' => $request->pelanggan_id,
            'subtotal' => $request->subtotal,
            'TotalHarga' => $totalAkhir,
            'diskon' => $request->diskon,
            'tunai' => $request->tunai,
            'kembalian' => $kembalian,
        ]);

        // simpan detail penjualan
        foreach ($request->produk_id as $key => $idProduk) {
            $produk = Produk::findOrFail($idProduk);
            $jumlah = $request->qty[$key];

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $idProduk,
                'jumlah' => $jumlah,
                'subtotal' => $produk->Harga * $jumlah,
            ]);

            // Kurangi stok
            $produk->Stok -= $jumlah;
            $produk->save();
        }

        return redirect()->route('penjualan.index')->with('success', 'Transaksi berhasil!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penjualan $penjualan)
    {
        $pelanggans = Pelanggan::all();
        return view('Penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'TanggalPenjualan' => 'required|date',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'TotalHarga' => 'required|numeric',
            'diskon' => 'nullable|numeric',
            'tunai' => 'required|numeric',
            'kembalian' => 'required|numeric'
        ]);

        $penjualan->update($request->all());

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }

    public function struk($id)
    {
        $penjualan = Penjualan::with('detailpenjualan.produk', 'pelanggan')->findOrFail($id);

        return view('penjualan.struk', compact('penjualan'));
    }

}
