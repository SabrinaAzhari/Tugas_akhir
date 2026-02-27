@extends('main')

@section('title', 'dashboard')

@section('breadcrumbs')

    <div class="breadcrumbs">

        <div class="col-sm-4">
            <div class="page-header float-left" >
                <div class="page-title">
                    <h1>Data Guru</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li class="active"><i class="fa fa-list"></i>
                        </li>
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

                    <div class="mb-3 pull-right">
                    <a href="{{ url('add_guru') }}" class="btn btn-success btn-sm">
                         <i class="fa fa-plus"></i> Add
                        </a>
                    </div>
                    
                    <table class="table table-bordered text-center">
                    <thead class="bg-primary text-white">
                            <tr>
                                <th> NO </th>
                                <th> Nama Guru </th>
                                <th> NUPTK </th>
                                <th> Mata Pelajaran</th>
                                <th> Aksi</th>
                            </tr>
                        </thead>
                        <tbody class=" text-center">
                            @foreach ($guru as $item)
                                <tr>
                                    <!-- pagination untuk mendapatkan ID berurutan -->
                                    <td>{{ ($guru->currentPage() - 1) * $guru->perPage() + $loop->iteration }}</td>
                                    <td>{{ $item->nama_guru }}</td>
                                    <td>{{ $item->nuptk }}</td>
                                    <td>{{ $item->mata_pelajaran }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('edit_guru/' . $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ url('dt_guru/' . $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data guru?')">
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
                        {{ $guru->links('vendor.pagination.default') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>

@endsection


