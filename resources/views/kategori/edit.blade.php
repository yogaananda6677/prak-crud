@extends('layout.master')
@section('title', 'Aplikasi Larvel')
@section('content')
<br>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h4>Form Edit Data</h4>
            <br>
            <form action="{{ route('kategori.update', $data->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Kategori <span class="text-danger">*</span></label>
                    <input  class="form-control" type="text" name="nama" id="nama" value="{{ $data->nama_kategori }}">
                </div>
    
                <br>
                <div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-success">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection