<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff; /* Menggunakan latar belakang putih untuk kesan bersih */
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px; /* Memberikan jarak antara header dan tabel */
            padding: 10px; /* Jarak dalam header */
            /* border-bottom: 2px solid black; Garis pemisah bawah header */
        }

        .header img {
            height: 100px; /* Atur tinggi logo menjadi lebih besar */
            width: auto; /* Biarkan lebar otomatis untuk menjaga rasio aspek */
        }

        h1 {
            text-align: center;
            margin: 0;
            font-size: 1.5em; /* Ukuran font judul yang lebih besar */
            color: black; /* Warna teks judul hitam */
        }

        .form-group {
            display: flex;
            justify-content: center;
            margin: 20px 0; /* Margin atas dan bawah untuk form-group */
        }

        table {
            border-collapse: collapse; /* Menghapus spasi antara sel */
            width: 95%; /* Lebar tabel */
            margin: 0 auto; /* Memusatkan tabel */
            border: 1px solid black; /* Garis pinggir luar tabel */
        }

        th, td {
            padding: 10px; /* Jarak dalam sel */
            text-align: left; /* Rata kiri */
            border: 1px solid black; /* Border untuk sel hitam */
        }

        th {
            /* background-color: #f4f4f4; Warna latar belakang header tabel */
            color: black; /* Warna teks header tabel */
        }

        tr:nth-child(even) {
            background-color: transparent; /* Tidak ada warna latar belakang untuk baris genap */
        }
    </style>
    <title>CETAK DATA PENGUNJUNG PERTANGGAL</title>
</head>

<body>
    <div class="header">
        <img src="{{ asset('images/logo_kota_bukittinggi.png') }}" alt="Logo Kota Bukittinggi">
        <h1>Laporan Data Pengunjung - Dinas KOMINFO Kota Bukittinggi</h1>
        <img src="{{ asset('images/logo_kominfo.png') }}" alt="Logo Dinas KOMINFO">
    </div>
    <div class="form-group">
        <table rules="all">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Asal</th>
                <th>Tujuan</th>
                <th>Email</th>
                <th>No HP</th>
            </tr>
            @foreach ($cetakpertanggal as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->asal }}</td>
                <td>{{ $item->tujuan }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->no_hp }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>

</html>
