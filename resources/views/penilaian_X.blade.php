@extends('main')

@section('title', 'dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">

        <div class="col-sm-4">
            <div class="page-header float-left" >
                <div class="page-title">
                    <h1>Penilaian Siswa</h1>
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
            <div class="card-body">

                <div class="card-body table-responsive">
                    
                    <form method="GET" action="{{ url('penilaian_siswa/X') }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <div class="d-flex align-items-center" style="gap: 20px;">

                                <!-- FILTER TAHUN -->
                                <select name="tahun_ajaran" class="form-control" style="width:200px;"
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
                                <select name="semester" class="form-control" style="width:200px;"
                                onchange="this.form.submit();">
                                    <option value="">-- Pilih Semester --</option>
                                    <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>
                                        Semester Ganjil
                                    </option>
                                    <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>
                                        Semester Genap
                                    </option>
                                </select>

                            </div>
                        </div>
                    </form>

                    <table class="table table-bordered text-center"> 
                    <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama </th>
                                <th> Kelas </th>
                                <th> Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table text-center">
                             @foreach ($siswa as $item)
                                <tr>
                                    <!-- pagination untuk mendapatkan ID berurutan -->
                                    <td>{{ ($siswa->currentPage() - 1) * $siswa->perPage() + $loop->iteration }}</td>
                                    <td>{{ $item->nama_siswa }}</td>
                                    <td>{{ optional($item->siswaSemester->first()->kelasRelasi)->nama_kelas ?? '-' }}</td>

                                    
                                    <td class="text-center">
                                        @if ($item->sudah_dinilai)
                                            <span class="btn btn-outline-secondary btn-sm"
                                             style="border-radius: 6px; padding: 4px 12px;">
                                             Telah Dinilai</span>
                                        @else
                                            <a href="{{ url('add_nilai/'.$item->id) }}"
                                            class="btn btn-warning btn-sm"
                                            style="border-radius: 6px; padding: 4px 12px;">
                                                Nilai
                                            </a>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                     <!-- menampilkan pagination links -->
                    <div class="pull-right">
                        {{  $siswa->links('vendor.pagination.default') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>

@endsection


