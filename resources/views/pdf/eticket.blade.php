<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .box {
            border: 1px solid #333;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            margin-top: 15px;
        }
        td {
            padding: 8px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>E-TICKET PESAWAT</h2>

    <table>
        <tr>
            <td><strong>Kode Booking</strong></td>
            <td>{{ $booking->booking_code }}</td>
        </tr>
        <tr>
            <td><strong>Nama Penumpang</strong></td>
            <td>{{ $booking->user->name ?? $booking->user_name }}</td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td>{{ $booking->user->email ?? $booking->user_email }}</td>
        </tr>
        <tr>
            <td><strong>Rute</strong></td>
            <td>{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</td>
        </tr>
        <tr>
            <td><strong>Maskapai</strong></td>
            <td>{{ $booking->flight->airline }}</td>
        </tr>
        <tr>
            <td><strong>Berangkat</strong></td>
            <td>{{ $booking->flight->departure_time }}</td>
        </tr>
        <tr>
            <td><strong>Tiba</strong></td>
            <td>{{ $booking->flight->arrival_time }}</td>
        </tr>
        <tr>
            <td><strong>Total Bayar</strong></td>
            <td>Rp {{ number_format($booking->total_price,0,',','.') }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>{{ strtoupper($booking->status) }}</td>
        </tr>
    </table>
</div>

</body>
</html>
