@extends('layouts.app')

<html>
<head>
    <title>Data Tiket</title>
</head>
<body>

<h2>Data Tiket Pesawat</h2>

<a href="{{ route('tiket.create') }}">+ Tambah Tiket</a>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Tujuan</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach ($data as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->tujuan }}</td>
        <td>{{ number_format($item->harga) }}</td>
        <td>
            <a href="{{ route('tiket.edit', $item->id) }}">Edit</a> |
            <form action="{{ route('tiket.destroy', $item->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>
