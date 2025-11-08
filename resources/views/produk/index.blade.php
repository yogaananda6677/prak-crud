@extends('layout.master')
@section('title' , 'Aplikasi Laravel')
@section('content')
<br>
<h1>Tabel Produk</h1>
<br>
<div class="container">
    <a href="{{ route('produk.create') }}" class="btn btn-success">+Tambah Data</a>
    <a href="{{ route('produk.excel') }}" class="btn btn-primary">Excel</a>
    <a href="{{ route('produk.pdf') }}" class="btn btn-danger">Pdf</a>
    <a href="{{ route('produk.chart') }}" class="btn btn-warning">Chart</a>
    <table class="table table-bordered table-striped" id="tabel-produk">
        <thead>
            <tr>
                <th style="width:1%">No.</th>
                <th style="width:5%">ID Produk</th>
                <th style="width:5%">Nama Produk</th>
                <th style="width:5%">Kategori</th>
                <th style="width:5%">Harga</th>
                <th style="width:5%">Stok</th>
                <th style="width:5%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataProduk as $data)
            <tr>
                <td> {{ $loop->iteration }}</td>
                <td> {{ $data->id }} </td>
                <td> {{ $data->nama_produk }} </td>
                <td> {{ $data->kategori->nama_kategori }} </td>
                <td> {{ number_format($data->harga, 0 ,',' , '.')}} </td>
                <td> {{ $data->stock }} </td>
                <td>
                    <form action="{{ route('produk.destroy', $data->id) }}" method="POST">@csrf
                    <a href="{{ route('produk.edit', $data->id) }}" class="btn btn-warning">Ubah</a>
                    <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            
            @endforeach
        </tbody>
    </table>
</div> 
@endsection