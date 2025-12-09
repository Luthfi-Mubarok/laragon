<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tiket Pesawat</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        h1 { color: #007bff; }
        table { width: 80%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .no-data { text-align: center; color: #dc3545; padding: 15px; }
    </style>
</head>
<body>
   <h1>Lutsal Travel ✈️</h1>
    <p></p>
    
    {{-- TOMBOL TAMBAH TIKET BARU --}}
    <a href="{{ route('tiket.create') }}"
       style="display: inline-block; padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; margin-bottom: 20px;">
       + Tambah Tiket Baru
    </a>
    
    <table>
       
        <thead>
            <tr>
                <th>ID</th>
                <th>Maskapai</th>
                <th>Asal</th>
                <th>Tujuan</th>
                <th>Waktu Keberangkatan</th>
                <th>Harga</th>
                <th>Aksi</th> </tr>
        </thead>