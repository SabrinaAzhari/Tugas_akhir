@extends('main')

@section ('title','dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">
        
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Penilaian Siswa</h1>
                </div>
            </div>
        </div>    
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li><a href=#>  Nilai</a></li>
                        
                    </ol>
                </div>
            </div>
        </div>
    </div> 
     
@endsection

@section('content')
<style>
    /* CARD FORM STYLE */
    .penilaian-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 25px;
        border-left: 6px solid #3f8bfd;   /* garis biru elegan */
        box-shadow: 0 6px 14px rgba(0,0,0,0.08);
        animation: fadeDown 0.4s ease;
        width: 100%;          /* default full width responsif */
        max-width: 900px;     /* maksimal lebar card */
        margin: 20px auto;    /* otomatis center horizontal */
        box-sizing: border-box; /* agar padding masuk ke lebar total */
    }

    /* anisami masuk */
    @keyframes fadeDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* judul */
    .penilaian-header {
        font-size: 22px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
        text-align: center;
        letter-spacing: 0.5px;
    }

    /* label */
    .label-kiri {
        width: 170px;
        font-weight: 600;
        color: #34495e;
        font-size: 17px;
    }

    /* input */
    .input-kecil {
        width: 150px;
        height: 33px;
        border-radius: 10px !important;
        border: 1px solid #cfd6df;
        padding-left: 10px;
        transition: 0.2s;
        font-size: 14px;
    }

    .input-kecil:focus {
        border-color: #3f8bfd;
        box-shadow: 0 0 4px rgba(63,139,253,0.4);
    }

    /* tombol save */
    .btn-save {
        background: #0d6efd;
        color: white;
        border-radius: 12px;
        padding: 7px 30px;
        font-weight: 600;
        border: none;
        transition: 0.25s;
    }

    .btn-save:hover {
        background:#0d6efd;
        transform: translateY(-2px);
    }
</style>
<div class="card-body">
    <div class="container penilaian-card">

        {{-- HEADER --}}
        <div class="mb-5">

    <!-- Judul form (tengah) -->
    <div class="penilaian-header text-center">
        Form Penilaian Siswa
    </div>

</div>


        <div class="d-flex justify-content-center">
            <div style="width: 70%;">

                <form method="POST" action="{{ url('/p_siswa/store') }}">
                    @csrf

                    <input type="hidden" name="id_siswa_smt" value="{{ $siswaSemester->id_siswa_smt }}">

                    @php
                        $total = $kriteria->count();
                        $setengah = ceil($total / 2);

                        $kiri = $kriteria->slice(0, $setengah);
                        $kanan = $kriteria->slice($setengah);
                    @endphp

                    <div class="row">

                        <!-- KOLOM KIRI -->
                        <div class="col-md-6">
                            @foreach ($kiri as $k)
                                <div class="d-flex align-items-center mb-3">
                                    <label class="label-kiri">{{ $k->nama_kriteria }}</label>
                                    <input type="number"
                                        name="nilai[{{ $k->id }}]"
                                        class="form-control input-kecil"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        required>
                                </div>
                            @endforeach
                        </div>

                        <!-- KOLOM KANAN -->
                        <div class="col-md-6">
                            @foreach ($kanan as $k)
                                <div class="d-flex align-items-center mb-3">
                                    <label class="label-kiri">{{ $k->nama_kriteria }}</label>
                                    <input type="number"
                                        name="nilai[{{ $k->id }}]"
                                        class="form-control input-kecil"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        required>
                                </div>
                            @endforeach
                        </div>

                    </div>


                    <div class="d-flex align-items-center mt-4" style="gap: 20px;">
                        <strong>{{ $siswa->nama_siswa }}</strong>

                        <div class="mx-auto">
                            <button type="submit" class="btn-save">Save</button>
                        </div>
                    </div>
                </form>


            </div>
        </div>

    </div>
</div>


@endsection