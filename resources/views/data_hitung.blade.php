@extends('main')

@section('title', 'dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">

        <div class="col-sm-4">
            <div class="page-header float-left" >
                <div class="page-title">
                    <h1>Data Perhitungan Kelas {{ $tingkat }}</h1>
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

            <div class="card">
                
                <div class="card-body table-responsive">

                <form method="GET" action="{{ url('d_hitung') }}">

                    <input type="hidden" name="kelas" value="{{ $tingkat }}">

                    <div class="d-flex mb-3" style="gap:15px;">

                        <select name="tahun_ajaran" class="form-control" style="width:200px;" onchange="this.form.submit();">
                            <option value="">-- Pilih Tahun --</option>

                            <option value="2024/2025" {{ request('tahun_ajaran')=='2024/2025' ? 'selected' : '' }}> 2024/2025 </option>
                            <option value="2025/2026" {{ request('tahun_ajaran')=='2025/2026' ? 'selected' : '' }}> 2025/2026 </option>
                            <option value="2026/2027" {{ request('tahun_ajaran')=='2026/2027' ? 'selected' : '' }}> 2026/2027 </option>
                        </select>

                        <select name="semester" class="form-control" style="width:200px;" onchange="this.form.submit();">
                            <option value="">-- Pilih Semester --</option>
                            <option value="Ganjil" {{ request('semester')=='Ganjil'?'selected':'' }}>Ganjil</option>
                            <option value="Genap" {{ request('semester')=='Genap'?'selected':'' }}>Genap</option>
                        </select>

                    </div>
                </form>

                <table class="table table-bordered text-center">
                
       
                        <!---matriks keputusan----->
                        <!-- judul tabel --> 
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Matrik Keputusan (X)</b>
                        </caption>

                        <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama Siswa </th>
                                <th> C1 </th>
                                <th> C2 </th>
                                <th> C3 </th>
                                <th> C4 </th>
                                <th> C5 </th>
                                <th> C6 </th>
                            </tr>
                        </thead>
                       <tbody>
                       @foreach($matriksX as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row['siswa']->nama_siswa }}</td>
                            <td>{{ $row['c1'] }}</td>
                            <td>{{ $row['c2'] }}</td>
                            <td>{{ $row['c3'] }}</td>
                            <td>{{ $row['c4'] }}</td>
                            <td>{{ $row['c5'] }}</td>
                            <td>{{ $row['c6'] }}</td>
                        </tr>
                        @endforeach
                       </tbody>
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Bobot Preferensi (W)</b>
                        </caption>

                        <thead class="bg-primary text-white">
                            <tr>
                                <th> C1 </th>
                                <th> C2 </th>
                                <th> C3 </th>
                                <th> C4 </th>
                                <th> C5 </th>
                                <th> C6 </th>
                            </tr>
                            <tbody>
                                <tr>
                                    <td>{{ $bobot['c1'] ?? '-' }}</td>
                                    <td>{{ $bobot['c2'] ?? '-' }}</td>
                                    <td>{{ $bobot['c3'] ?? '-' }}</td>
                                    <td>{{ $bobot['c4'] ?? '-' }}</td>
                                    <td>{{ $bobot['c5'] ?? '-' }}</td>
                                    <td>{{ $bobot['c6'] ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </thead>
                        
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Matrik Ternormalisasi (R)</b>
                        </caption>

                        <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama Siswa </th>
                                <th> C1 </th>
                                <th> C2 </th>
                                <th> C3 </th>
                                <th> C4 </th>
                                <th> C5 </th>
                                <th> C6 </th>
                            </tr>
                             <tbody>
                              @foreach($matriksR as $i => $row)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $row['siswa']->nama_siswa }}</td>
                                    <td>{{ number_format($row['c1'], 4) }}</td>
                                    <td>{{ number_format($row['c2'], 4) }}</td>
                                    <td>{{ number_format($row['c3'], 4) }}</td>
                                    <td>{{ number_format($row['c4'], 4) }}</td>
                                    <td>{{ number_format($row['c5'], 4) }}</td>
                                    <td>{{ number_format($row['c6'], 4) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </thead>
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Matrik Ternormalisasi Terbobot (Y)</b>
                        </caption>

                        <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama Siswa </th>
                                <th> C1 </th>
                                <th> C2 </th>
                                <th> C3 </th>
                                <th> C4 </th>
                                <th> C5 </th>
                                <th> C6 </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matriksY as $i => $row)
                            <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $row['siswa']->nama_siswa }}</td>
                            <td>{{ number_format($row['c1'],4) }}</td>
                            <td>{{ number_format($row['c2'],4) }}</td>
                            <td>{{ number_format($row['c3'],4) }}</td>
                            <td>{{ number_format($row['c4'],4) }}</td>
                            <td>{{ number_format($row['c5'],4) }}</td>
                            <td>{{ number_format($row['c6'],4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Solusi Ideal Positif (A+)</b>
                        </caption>

                        <thead class="bg-primary text-white">
                            <tr>
                                
                                <th> C1 </th>
                                <th> C2 </th>
                                <th> C3 </th>
                                <th> C4 </th>
                                <th> C5 </th>
                                <th> C6 </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach($idealPositif as $v)
                                <td>{{ number_format($v,4) }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Solusi Ideal Negatif (-A)</b>
                        </caption>
                        <thead class="bg-primary text-white">
                            <tr>
                                
                                <th> C1 </th>
                                <th> C2 </th>
                                <th> C3 </th>
                                <th> C4 </th>
                                <th> C5 </th>
                                <th> C6 </th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach($idealNegatif as $v)
                                <td>{{ number_format($v,4) }}</td>
                                @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Jarak Solusi Ideal Positif</b>
                        </caption>
                        <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama </th>
                                <th>D<sup>+</sup></th>
                            </tr>
                        </thead>
                        <tbody>
                         @foreach($hasil as $i => $row)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $row['siswa']->nama_siswa }}</td>
                            <td>{{ number_format($row['d_plus'], 4) }}</td>
                        </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">

                        <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Jarak Solusi Ideal Negatif</b>
                        </caption>

                        <thead class="bg-primary text-white">
                        <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>D<sup>-</sup></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($hasil as $i => $row)
                        <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $row['siswa']->nama_siswa }}</td>
                        <td>{{ number_format($row['d_minus'], 4) }}</td>
                        </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                 <div class="card-body table-responsive">
                    <table class="table table-bordered text-center">
                    <!-- judul tabel -->
                        <caption class="text-center mb-3" style="caption-side: top; text-align: center; margin-bottom: 10px; color: black;">
                            <b>Nilai Preferensi</b>
                        </caption>

                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Nilai Preferensi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($hasil as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row['siswa']->nama_siswa }}</td>
                            <td><b>{{ number_format($row['nilai_preferensi'], 5) }}</b></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            
        </div>
     </div>
  </div>
@endsection


