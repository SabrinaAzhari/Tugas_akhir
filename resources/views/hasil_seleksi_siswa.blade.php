@extends('main')

@section('title', 'dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">

        <div class="col-sm-4">
            <div class="page-header float-left" >
                <div class="page-title">
                    <h1>Hasil Penilaian Siswa</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li class="active"><i class="fa fa-list"></i>
                        <li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('content')
    <div class="content mt-3">

        <div class="animated fadeIn">
 
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body table-responsive">

                <form method="GET" action="{{ url('ha_seleksi') }}" class="mb-3">
    <div class="d-flex justify-content-between align-items-center">

        <!-- BAGIAN FILTER -->
        <div class="d-flex align-items-center" style="gap: 20px;">

            <!-- FILTER TAHUN -->
            <select name="tahun_ajaran"
                    class="form-control"
                    style="width:200px;"
                    onchange="this.form.submit();">

                <option value="">-- Pilih Tahun --</option>

                @foreach($listTahun as $thn)
                    <option value="{{ $thn->tahun_ajaran }}"
                        {{ request('tahun_ajaran') == $thn->tahun_ajaran ? 'selected' : '' }}>
                        {{ $thn->tahun_ajaran }}
                    </option>
                @endforeach
            </select>

            <!-- FILTER SEMESTER -->
            <select name="semester"
                    class="form-control"
                    style="width:200px;"
                    onchange="this.form.submit();">

                <option value="">-- Pilih Semester --</option>

                @foreach($listSemester as $smt)
                    <option value="{{ $smt->semester }}"
                        {{ request('semester') == $smt->semester ? 'selected' : '' }}>
                        Semester {{ $smt->semester }}
                    </option>
                @endforeach
            </select>

            <!-- FILTER TINGKAT -->
            <select name="nama_tingkat"
                    class="form-control"
                    style="width:200px;"
                    onchange="this.form.submit();">

                <option value="">-- Pilih Tingkat --</option>

                @foreach($listTingkat as $tingkat)
                    <option value="{{ $tingkat->nama_tingkat }}"
                        {{ request('nama_tingkat') == $tingkat->nama_tingkat ? 'selected' : '' }}>
                        Kelas {{ $tingkat->nama_tingkat }}
                    </option>
                @endforeach
            </select>

        </div>

    </div>
</form>


                    <table class="table table-bordered text-center">
                    <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama Siswa </th>
                                <th> NIS </th>
                                <th> Kelas </th>
                                <th> Nilai</th>
                                <th> Rank</th>
                            </tr>
                    </thead>  
                    <tbody>
                     @foreach ($hasil_topsis as $item)
                       
                        <tr>
                            <td>{{ $loop->iteration }}</td> {{-- nomor urut --}}
                            <td>{{ $item->siswa->nama_siswa ?? '-' }}</td>
                            <td>{{ $item->siswa->nis ?? '-' }}</td>
                            <td>
                                {{ $item->siswa->siswaSemester->first()->kelasRelasi->nama_kelas ?? '-' }}
                            </td>
                            <td>{{ number_format($item->nilai_preferensi, 5) }}</td>
                            <td>{{ $item->peringkat }}</td>
                        </tr>
                    @endforeach
                   </tbody>
                   </table>
                </div>   
            
            </div>
        </div>
    </div>
 </div>

@endsection


