<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Tambah Tiket</title></head>
<body>
<h2>Tambah Tiket Pesawat</h2>
<form method="post">
    Maskapai: <input type="text" name="maskapai"><br><br>
    Asal: <input type="text" name="asal"><br><br>
    Tujuan: <input type="text" name="tujuan"><br><br>
    Tanggal: <input type="date" name="tanggal_berangkat"><br><br>
    Harga: <input type="number" name="harga"><br><br>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $maskapai = $_POST['maskapai'];
    $asal = $_POST['asal'];
    $tujuan = $_POST['tujuan'];
    $tanggal = $_POST['tanggal_berangkat'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "INSERT INTO tiket VALUES('', '$maskapai', '$asal', '$tujuan', '$tanggal', '$harga')");
    header("Location: index.php");
}
?>
</body>
</html>
