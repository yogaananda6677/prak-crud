@extends('layout.master')
@section('title', 'Aplikasi Larvel')
@section('content')
<br>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h4>Form Input Data</h4>
            <br>
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('produk.store')  }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Produk <span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="nama" id="nama">
                </div>
                <div class="form-group">
                    <label for="kategori">Kategori <span class="text-danger">*</span></label>
                    <select class="form-control" name="kategori" id="kategori">
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach ($dataKategori as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="harga">Harga<span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="harga" id="harga">
                </div>
                <div class="form-group">
                    <label for="stock">Stock <span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="stock" id="stock">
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