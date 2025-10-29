@extends('main')

@section ('title','dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">
        
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Cetak Data Pengunjung</h1>
                </div>
            </div>
        </div>    
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li class="active"><i class="fa fa-print"></i></li>
                    </ol>
                </div>
            </div>
        </div>
    </div> 
     
@endsection

@section('content')
<div class="content mt-3">

                <div class="car-body">
                    <div class="input-grup mb-3">
                        <label for="label"> Tanggal Awal </label> 
                        <input type="date" name="tglawal" id="tglawal" class="form-control" />
                    </div>
                    <div class="input-grup mb-3">
                        <label for="label"> Tanggal Akhir </label> 
                        <input type="date" name="tglakhir" id="tglakhir" class="form-control" />
                    </div>
                </div>

                <div class ="input-grup mb-3">
                <a href ="" onclick="this.href='/cetak_data_pertanggal/'+document.getElementById('tglawal').value + 
                '/' + document.getElementById('tglakhir').value"
                target="_blank" class="btn btn-primary col-md-12">Cetak Laporan Pertanggal <i class="fa fa-print"></i> </a>
                </div>
@endsection