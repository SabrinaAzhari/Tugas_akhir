@extends('main')

@section ('title','dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">
        
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Data Guru</h1>
                </div>
            </div>
        </div>    
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li><a href=#> Guru</a></li>
                        <li class="active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div> 
     
@endsection


@section('content')

<style>
    .form-container {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px 30px 30px 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        border-left: 6px solid #1e88e5; /* biru tetap di kiri */
        position: relative;
        transition: 0.3s;
    }

    .form-container:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.18);
    }

    /* tombol back pojok kanan atas */
    .btn-back {
        position: absolute;
        top: 18px;
        right: 18px;
        background: #9e9e9e;
        color: white;
        padding: 5px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #757575;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
    }

    .btn-custom {
        padding: 6px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }
</style>



<div class="content mt-4">
                
        <div class="animated fadeIn">               
            
        <div class="card-body d-flex justify-content-center">
            <div class="col-md-5">

                <div class="form-container">
                    
                    <a href="{{ url('dt_guru')}}" class="btn-back">
                        <i class="fa fa-undo"></i> Back
                    </a>
 
                     
                            <form action="{{ url('dt_guru/'.$guru->id) }}" method="post">
                                @method('PATCH')
                                @csrf
                                <div class="mb-3 mt-3">
                                    <label for="nama_guru">Nama Guru</label>
                                    <input type="text"  name="nama_guru" class="form-control" value="{{$guru ->nama_guru}}" required>
                                </div>
                                <div class="mb-3 mt-3">
                                    <label for="nuptk">NUPTK</label>
                                    <input type="text" class="form-control" name="nuptk" value="{{$guru ->nuptk}}" onkeypress="return /[0-20]/.test(event.key)" required>
                                </div>
                               <div class="mb-3 mt-3">
                                    <label for="mata_pelajaran">Mata Pelajaran</label>
                                    <input type="text" class="form-control" name="mata_pelajaran" value="{{$guru ->mata_pelajaran}}" onkeypress="return /[a-zA-Z\s]/.test(event.key)"  required>
                               </div>
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-custom">
                                        Save
                                    </button>
                                </div>
                                
                            </form>    
                        </div>
                    </div>
        </div>
    </div>
</div>

@endsection