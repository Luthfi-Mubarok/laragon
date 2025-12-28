<?php
include 'config/database.php';
$flights = mysqli_query($conn, "SELECT * FROM flights");
?>

<!DOCTYPE html>
<html>
<head>
<title>Tiket Pesawat</title>
</head>
<body>

<h2>Cari Tiket Pesawat</h2>

<?php while($f = mysqli_fetch_assoc($flights)): ?>
  <div style="border:1px solid #ccc;padding:10px;margin:10px">
    <b><?= $f['airline'] ?></b><br>
    <?= $f['from_city'] ?> → <?= $f['to_city'] ?><br>
    <?= $f['depart_time'] ?> - <?= $f['arrive_time'] ?><br>
    Rp <?= number_format($f['price']) ?><br>

    <a href="pesan.php?id=<?= $f['id'] ?>">Pesan</a>
  </div>
<?php endwhile; ?>

<a href="login.php">Login</a> |
<a href="register.php">Register</a>

</body>
</html>
