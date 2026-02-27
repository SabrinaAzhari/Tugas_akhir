@extends('main')

@section('breadcrumbs')

    <div class="breadcrumbs">

        <div class="col-sm-4">
            <div class="page-header float-left" >
                <div class="page-title">
                    <h1>Data Siswa</h1>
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

                    <form method="GET" action="{{ url('dt_siswa') }}" class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">

                            <!-- BAGIAN FILTER -->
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
                                    @foreach($listSemester as $smt)
                                        <option value="{{ $smt->semester }}"
                                            {{ request('semester') == $smt->semester ? 'selected' : '' }}>
                                            Semester {{ $smt->semester }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- FILTER KELAS -->
                               <select name="nama_tingkat" class="form-control" style="width:200px;"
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

                            <!-- BUTTON ADD -->
                            <a href="{{ url('add_siswa') }}" class="btn btn-success btn-sm">
                                <i class="fa fa-plus"></i> Add
                            </a>

                        </div>
                    </form>


                    <table class="table table-bordered text-center">
                    <thead class="bg-primary text-white">
                        <tr>
                                <th> NO </th>
                                <th> Nama Siswa </th>
                                <th> NIS </th>
                                <th> kelas </th>
                                <th> Semester</th>
                                <th> Tahun Ajaran </th>
                                <th> Alamat</th>
                                <th> Aksi</th>
                        </tr>
                    </thead>
                        <tbody class="table text-center">
                            @foreach ($siswa as $item)
                                <tr>
                                    <!-- pagination untuk mendapatkan ID berurutan -->
                                    @php
                                        $semester = $item->siswaSemester->first();
                                    @endphp

                                    <td>{{ ($siswa->currentPage() - 1) * $siswa->perPage() + $loop->iteration }}</td>
                                    <td>{{ $item->nama_siswa }}</td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $semester?->kelas?->nama_kelas ?? '-' }}</td>
                                    <td>{{ $semester?->tahunAjaran?->semester ?? '-' }}</td>
                                    <td>{{ $semester?->tahunAjaran?->tahun_ajaran ?? '-' }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('edit_siswa/' . $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ url('dt_siswa/' . $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data siswa?')">
                                            @method('delete')
                                            @csrf
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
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


