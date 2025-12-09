<?php include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tiket WHERE id_tiket=$id"));
?>
<!DOCTYPE html>
<html>
<head><title>Edit Tiket</title></head>
<body>
<h2>Edit Tiket</h2>
<form method="post">
    Maskapai: <input type="text" name="maskapai" value="<?= $data['maskapai'] ?>"><br><br>
    Asal: <input type="text" name="asal" value="<?= $data['asal'] ?>"><br><br>
    Tujuan: <input type="text" name="tujuan" value="<?= $data['tujuan'] ?>"><br><br>
    Tanggal: <input type="date" name="tanggal_berangkat" value="<?= $data['tanggal_berangkat'] ?>"><br><br>
    Harga: <input type="number" name="harga" value="<?= $data['harga'] ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $maskapai = $_POST['maskapai'];
    $asal = $_POST['asal'];
    $tujuan = $_POST['tujuan'];
    $tanggal = $_POST['tanggal_berangkat'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "UPDATE tiket SET 
        maskapai='$maskapai',
        asal='$asal',
        tujuan='$tujuan',
        tanggal_berangkat='$tanggal',
        harga='$harga'
        WHERE id_tiket=$id");
    header("Location: index.php");
}
?>
</body>
</html>
