<!DOCTYPE html>
<html>
<head>
    <title>Edit Tiket</title>
</head>
<body>

<h2>Edit Tiket</h2>

<form action="{{ route('tiket.update', $tiket->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ $tiket->nama }}" required><br><br>

    <label>Tujuan:</label><br>
    <input type="text" name="tujuan" value="{{ $tiket->tujuan }}" required><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" value="{{ $tiket->harga }}" required><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="{{ route('tiket.index') }}">Kembali</a>

</body>
</html>
