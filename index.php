<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Tiket Pesawat</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { border-collapse: collapse; width: 80%; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        a { text-decoration: none; margin: 5px; }
    </style>
</head>
<body>
    <h2>📋 Daftar Tiket Pesawat</h2>
    <a href="tambah.php">+ Tambah Tiket Baru</a>
    <table>
        <tr>
            <th>No</th>
            <th>Maskapai</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $result = mysqli_query($conn, "SELECT * FROM tiket");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>$no</td>
                    <td>{$row['maskapai']}</td>
                    <td>{$row['asal']}</td>
                    <td>{$row['tujuan']}</td>
                    <td>{$row['tanggal_berangkat']}</td>
                    <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                    <td>
                        <a href='edit.php?id={$row['id_tiket']}'>Edit</a> |
                        <a href='hapus.php?id={$row['id_tiket']}' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                    </td>
                  </tr>";
            $no++;
        }
        ?>
    </table>
</body>
</html>
