<html>
    <head>
        <title>Cetak PDF</title>
    </head>
    <body>
        <style>
            .tabel {
                font-family: sans-serif ;
                border-collapse: collapse;
                color: #23232323;
            }

            .table1, th, td {
                border: 1px solid #999;
                padding: 8px 20px;
            }   

        </style>
        <h4 align="center" >Laporan Data Produk</h4>
        <table class="table table-bordered table-striped table-bordered">
            <thead>
                <tr class="table1">
                    <th style="width:1%">No.</th>
                    <th style="width:5%">ID Produk</th>
                    <th style="width:5%">Nama Produk</th>
                    <th style="width:5%">Kategori</th>
                    <th style="width:5%">Harga</th>
                    <th style="width:5%">Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataProduk as $data)
                <tr class="table1">
                    <td> {{ $loop->iteration }}</td>
                    <td> {{ $data->id }} </td>
                    <td> {{ $data->nama_produk }} </td>
                    <td> {{ $data->kategori->nama_kategori }} </td>
                    <td> {{ number_format($data->harga, 0 ,',' , '.')}} </td>
                    <td> {{ $data->stock }} </td>
                </tr>
                
                @endforeach
            </tbody>
            <script>
                window.print();
            </script>
    </body>
</html>