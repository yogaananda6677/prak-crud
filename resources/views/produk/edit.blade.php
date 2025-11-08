@extends('layout.master')
@section('title', 'Aplikasi Larvel')
@section('content')
<br>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h4>Form Edit Data</h4>
            <br>
            <form action="{{ route('produk.update', $data->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="kode">ID Produk <span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="id" id="id" value="{{ $data->id }}">
                </div>
                <div class="form-group">
                    <label for="nama">Nama Produk <span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="nama" id="nama" value="{{ $data->nama_produk }}">
                </div>

                 <div class="form-group">
                    <label for="kategori">Kategori <span class="text-danger">*</span></label>
                    <select class="form-control" name="kategori" id="kategori">
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach ($dataKategori as $kategori)
                        <option value="{{ $kategori->id }}" {{ $data->kategori_id == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="harga">Harga<span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="harga" id="harga" value="{{ $data->harga }}">
                </div>
                <div class="form-group">
                    <label for="stock">Stock <span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="stock" id="stock" value="{{ $data->stock }}">
                </div>
                <br>
                <div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('produk.index') }}" class="btn btn-success">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection