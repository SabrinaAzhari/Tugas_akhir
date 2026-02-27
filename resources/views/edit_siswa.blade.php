@extends('main')

@section ('title','dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">
        
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Data Siswa</h1>
                </div>
            </div>
        </div>    
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li><a href=#> Siswa</a></li>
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

                    <a href="{{ url('dt_siswa')}}" class="btn-back">
                        <i class="fa fa-undo"></i> Back
                    </a>

                    <form action="{{ url('dt_siswa/'.$siswa->id) }}" method="post">
                        @method('PATCH')
                        @csrf

                        <div class="form-group">
                            <label>Nama Siswa</label>
                            <input type="text" name="nama_siswa" 
                                class="form-control" 
                                value="{{ $siswa->nama_siswa }}" required>
                        </div>

                        <div class="form-group">
                            <label>NIS</label>
                            <input type="text" class="form-control" 
                                name="nis" 
                                value="{{ $siswa->nis }}" 
                                onkeypress="return /[0-9]/.test(event.key)" required>
                        </div>

                        <div class="form-group">
                            <label>Kelas</label>
                            <select class="form-control" name="id_kelas" required>
                                <option value="">--Kelas--</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}"
                                        {{ isset($siswaSemester) && $siswaSemester->id_kelas == $k->id_kelas ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3 mt-3">
                            <label>Semester</label>
                            <select class="form-control" name="semester">
                                <option value="Ganjil"
                                    {{ isset($siswaSemester) && 
                                    $tahunAjaran->where('id_tahun_ajaran',$siswaSemester->id_tahun_ajaran)->first()->semester == 'Ganjil' 
                                    ? 'selected' : '' }}>
                                    Ganjil
                                </option>

                                <option value="Genap"
                                    {{ isset($siswaSemester) && 
                                    $tahunAjaran->where('id_tahun_ajaran',$siswaSemester->id_tahun_ajaran)->first()->semester == 'Genap' 
                                    ? 'selected' : '' }}>
                                    Genap
                                </option>
                            </select>
                        </div>

                        <div class="mb-3 mt-3">
                            <label>Tahun Ajaran</label>
                            <select class="form-control" name="id_tahun_ajaran" required>
                                <option value="">--Tahun Ajaran--</option>
                                @foreach($tahunAjaran as $ta)
                                    <option value="{{ $ta->id_tahun_ajaran }}"
                                        {{ isset($siswaSemester) && $siswaSemester->id_tahun_ajaran == $ta->id_tahun_ajaran ? 'selected' : '' }}>
                                        {{ $ta->tahun_ajaran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" class="form-control" 
                                name="alamat" 
                                value="{{ $siswa->alamat }}" required>
                        </div>

                        <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-custom"> Save </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection