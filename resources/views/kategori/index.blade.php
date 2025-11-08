@extends('layout.master')
@section('title' , 'Aplikasi Laravel')
@section('content')
<br>
<h1>Tabel Produk</h1>
<br>
<div class="container">
    <a href="{{ route('kategori.create') }}" class="btn btn-success">+Tambah Data</a>
    <table class="table table-bordered table-striped" id="tabel-produk">
        <thead>
            <tr>
                <th style="width:1%">No.</th>
                <th style="width:5%">ID Kategori</th>
                <th style="width:5%">Nama Kategori</th>
                <th style="width:5%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataKategori as $data)
            <tr>
                <td> {{ $loop->iteration }}</td>
                <td> {{ $data->id }} </td>
                <td> {{ $data->nama_kategori }} </td>
                <td>
                    <form action="{{ route('kategori.destroy', $data->id) }}" method="POST">@csrf
                    <a href="{{ route('kategori.edit', $data->id) }}" class="btn btn-warning">Ubah</a>
                    <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            
            @endforeach
        </tbody>
    </table>
</div> 
@endsection