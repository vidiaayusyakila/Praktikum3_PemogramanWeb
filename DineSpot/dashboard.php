<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

if(!isset($_SESSION['reservasi'])){
    $_SESSION['reservasi'] = [];
}

if(isset($_POST['tambah'])){
    
    $nama = $_POST['nama'];
    $resto = $_POST['resto'];
    $tanggal = $_POST['tanggal'];
    $orang = $_POST['orang'];

    $data = [
        "nama" => $nama,
        "resto" => $resto,
        "tanggal" => $tanggal,
        "orang" => $orang
    ];

    $_SESSION['reservasi'][] = $data;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>DineSpot Dashboard</title>
</head>
<body>

<h2>Selamat Datang di DineSpot</h2>
<p>User: <?php echo $_SESSION['user']; ?></p>

<h3>Buat Reservasi Restoran (CREATE)</h3>

<form method="POST">

Nama Pemesan <br>
<input type="text" name="nama" required><br><br>

Pilih Restoran <br>
<select name="resto">
<option value="The Valley Bistro Cafe">The Valley Bistro Cafe</option>
<option value="Kampung Daun">Kampung Daun</option>
<option value="Warung Nasi Ampera">Warung Nasi Ampera</option>
<option value="Sierra Cafe">Sierra Cafe</option>
</select><br><br>

Tanggal Reservasi <br>
<input type="date" name="tanggal" required><br><br>

Jumlah Orang <br>
<input type="number" name="orang" required><br><br>

<input type="submit" name="tambah" value="Reservasi">

</form>

<hr>

<h3>Daftar Reservasi (READ)</h3>

<table border="1" cellpadding="10">
<tr>
<th>Nama</th>
<th>Restoran</th>
<th>Tanggal</th>
<th>Jumlah Orang</th>
</tr>

<?php
foreach($_SESSION['reservasi'] as $r){
    echo "<tr>";
    echo "<td>".$r['nama']."</td>";
    echo "<td>".$r['resto']."</td>";
    echo "<td>".$r['tanggal']."</td>";
    echo "<td>".$r['orang']."</td>";
    echo "</tr>";
}
?>

</table>

<br>
<a href="login.php">Logout</a>

</body>
</html>