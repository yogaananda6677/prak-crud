<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProdukExport;

class ProdukController extends Controller
{
    public function index(){

        $data  = Produk::all();
        return view('produk.index' , ['dataProduk' => $data]);
    }

    public function create(){
        $dataKategori = Kategori::all();
        return view('produk.create', compact('dataKategori'));
    }

    public function store(Request $request){
        $message = [
            'required' => ':attribute wajib diisi cuy',
            'unique' => ':attribute sudah digunakan cuy',
            'numeric' => ':attribute harus berupa angka',
        ];

        $validateData = $request->validate([
            'nama' => 'required|unique:produk,nama_produk',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'stock' => 'required|numeric',
        ], $message);

        $data = new Produk();
        $data->nama_produk = $request->nama;
        $data->kategori_id = $request->kategori;
        $data->harga = $request->harga;
        $data->stock = $request->stock;
        $data->save();
        return redirect()->route('produk.index')->with('success', 'Data berhasil ditambahkan');
        
    }

    public function edit($id){
        $data = Produk::find($id);
        $dataKategori = Kategori::all();
        return view('produk.edit', ['data' => $data, 'dataKategori' => $dataKategori]);
    }

    public function update(Request $request, $id){
        $data = Produk::find($id);
        $data->nama_produk = $request->nama;
        $data->kategori_id = $request->kategori;
        $data->harga = $request->harga;
        $data->stock = $request->stock;
        $data->save();
        return redirect()->route('produk.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id){
        $data = Produk::find($id);
        $data->delete();
        return redirect("/tampil-produk")->with('success', 'Data berhasil dihapus');
    }

    public function excel()
    {
        return Excel::download(new ProdukExport, 'produk.xlsx');
    }

    public function pdf()
    {
        $dataProduk = Produk::all();
        return view('produk.pdfProduk', compact('dataProduk'));
    }

    public function chart() {
        $dataLabel = Produk::orderBy('nama_produk' , 'asc')->pluck('nama_produk')->toArray();
        $dataStock = Produk::orderBy('nama_produk' , 'asc')->pluck('stock')->toArray();
        return view('produk.chart', compact('dataLabel', 'dataStock'));
    }

}
