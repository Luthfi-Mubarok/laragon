<!DOCTYPE html>
<html>
<head>
    <title>Hasil Penerbangan</title>
</head>
<body>

<h2>Hasil Penerbangan</h2>
<p>{{ $origin }} → {{ $destination }} | {{ $date }}</p>

@if($flights->isEmpty())
    <p><b>Tidak ada penerbangan tersedia</b></p>
@else
    <table border="1" cellpadding="10">
        <tr>
            <th>Maskapai</th>
            <th>No. Flight</th>
            <th>Berangkat</th>
            <th>Tiba</th>
            <th>Harga</th>
        </tr>

        @foreach($flights as $flight)
        <tr>
            <td>{{ $flight->airline }}</td>
            <td>{{ $flight->flight_number }}</td>
            <td>{{ $flight->departure_time }}</td>
            <td>{{ $flight->arrival_time }}</td>
            <td>Rp {{ number_format($flight->price) }}</td>
        </tr>
        @endforeach
    </table>
@endif

<br>
<a href="/">← Cari Lagi</a>

</body>
</html>
