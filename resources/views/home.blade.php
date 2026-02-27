@extends('main')

@section ('title', 'Dashboard')

@section('breadcrumbs')
    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>Dashboard</h1>
                </div>
            </div>
        </div>    
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li class="active"><i class="fa fa-dashboard"></i></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="content mt-3">
    <div class="animated fadeIn">

        <div class="card shadow-sm">
            
            <!-- Body Card -->
            <div class="card-body"
            style="background-color:#cfeaf6;
                    border-radius:10px;
                    color:#0f3d4c;">

                <h3 class="text-center mt-3">Sistem Pendukung Keputusan Pemilihan Siswa Berprestasi SMA Negeri 1 Pariangan</h3>
              
                <h3 class="text-center mt-3"> Visi Dan Misi SMA Negeri 1 Pariangan</h3>

                <h4 class="text-justify mt-3">Visi</h4>
                <p class="text-justify mt-3" style="color:#1f4f5f;">
                    Beriman, bertaqwa, berkarakter, berprestasi, berbudaya,
                    dan berdaya saing global.
                </p>

                <h4 class="text-justify mt-4">Misi</h4>
                <ol class="text-justify mt-3" style="list-style-position: inside;">
                    <li>Menciptakan warga sekolah yang beriman dan bertaqwa kepada Tuhan Yang Maha Esa.</li>
                    <li>Melaksanakan pembelajaran dan bimbingan secara efektif dan efisien dengan memanfaatkan IT dan lingkungan sekolah.</li>
                    <li>Menciptakan prestasi akademik dan non-akademik yang kompetitif.</li>
                    <li>Membudayakan literasi.</li>
                    <li>Melaksanakan kewirausahaan.</li>
                    <li>Mewujudkan lingkungan sekolah yang sehat, bersih, hijau, nyaman, dan asri.</li>
                    <li>Membudayakan tradisi/adat istiadat yang berlaku di lingkungan setempat.</li>
                    <li>Membudayakan perilaku hidup sehat dan peduli lingkungan berkelanjutan.</li>
                    <li>Menghasilkan lulusan yang unggul dalam pengetahuan dan teknologi serta mampu bersaing di tingkat global.</li>
                </ol>

            </div>
            </div>
        </div>

    </div>
</div>
@endsection


