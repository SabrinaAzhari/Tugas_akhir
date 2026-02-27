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
                        <li><a href=#> Siswa </a></li>
                        <li class="active">Add</li>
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

    /* tombol back di pojok kanan atas */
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

                    <!-- tombol Back pindah ke kanan atas -->
                    <a href="{{ url('dt_siswa')}}" class="btn-back">
                        <i class="fa fa-undo"></i> Back
                    </a>
                            <form action="{{ url('dt_siswa')}}" method="post">
                                @csrf
                                <div class="mb-3 mt-3">
                                    <label for="nama_siswa">Nama Siswa</label>
                                    <input type="text" name="nama_siswa" id="nama_siswa" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>NIS</label>
                                    <input 
                                        type="text" 
                                        name="nis" 
                                        id="nis"
                                        class="form-control"
                                        list="list_siswa"
                                        maxlength="5"
                                        pattern="\d{4,5}"
                                        inputmode="numeric"
                                        placeholder="Ketik atau pilih NIS"
                                        required
                                    >

                                    <datalist id="list_siswa">
                                        @foreach($siswa as $s)
                                            <option value="{{ $s->nis }}">
                                                {{ $s->nis }} - {{ $s->nama_siswa }}
                                            </option>
                                        @endforeach
                                    </datalist>
                                </div>
                                
                                <div class="mb-3 mt-3">
                                    <label for="nama_kelas"> Kelas</label>
                                    <select name="kelas" class="form-control">
                                    <option value="">--Kelas--</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>

                                </div>
                                <div class="mb-3 mt-3">
                                    <label for="semester">Semester</label>
                                    <select class="form-control" name="semester" required>
                                        <option value="">--Pilih Semester--</option>
                                        <option value="Ganjil">Ganjil</option>
                                        <option value="Genap">Genap</option>
                                    </select>
                                 <div class="mb-3 mt-3">
                                    <label for="tahun_ajaran"> Tahun Ajaran</label>
                                    <select class="form-control" name="tahun_ajaran"  required>
                                        <option value="">--Tahun Ajaran--</option>
                                        <option value="2024/2025">2024/2025</option>
                                        <option value="2025/2026">2025/2026</option>
                                        <option value="2026/2027">2026/2027</option>
                                    </select>
                                </div>
                                <div class="mb-3 mt-3">
                                    <label for="alamat"> Alamat</label>
                                    <input type="text" class="form-control" name="alamat" id="alamat" onkeypress="return /[a-zA-Z\s]/.test(event.key)"  required>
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

<script>
document.getElementById('nis').addEventListener('input', function() {

    let nis = this.value;

    if (nis.length >= 4) {  // supaya tidak fetch saat kosong
        fetch('/get_siswa/' + nis)
            .then(response => response.json())
            .then(result => {

                if (result.status === true) {
                    document.getElementById('nama_siswa').value = result.data.nama_siswa ?? '';
                    document.getElementById('alamat').value = result.data.alamat ?? '';
                } else {
                    document.getElementById('nama_siswa').value = '';
                    document.getElementById('alamat').value = '';
                }

            })
            .catch(error => {
                console.log('Error:', error);
            });
    }
});
</script>
@endsection