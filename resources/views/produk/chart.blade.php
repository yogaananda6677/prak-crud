@extends('layout.master')
@section('title', 'Aplikasi Laravel')
@section('content')
<div class="container">
    <h1 class="text-center mb-4">Chart Produk</h1>
    
    <div class="card">
        <div class="card-body">
            <div id="chartProduk"></div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5>Total Produk</h5>
                    <h3>{{ count($dataLabel) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5>Total Stock</h5>
                    <h3>{{ array_sum($dataStock) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5>Stock Terbanyak</h5>
                    <h3>{{ max($dataStock) }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    var labelProduk = {!! json_encode($dataLabel) !!};
    var stockProduk = {!! json_encode($dataStock) !!};

    var options = {
        series: [{
            name: 'Stock Produk',
            data: stockProduk
        }],
        chart: {
            type: 'bar',
            height: 350
        },
        colors: ['#3498db'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '60%',
            }
        },
        dataLabels: {
            enabled: true
        },
        xaxis: {
            categories: labelProduk
        },
        yaxis: {
            title: {
                text: 'Jumlah Stock'
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#chartProduk"), options);
    chart.render();
</script>

<style>
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        color: #2c3e50;
        font-weight: 600;
    }
</style>
@endsection