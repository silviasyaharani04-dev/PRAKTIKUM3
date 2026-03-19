<?php
session_start();

// ===== VALIDASI LOGIN (penghubung soal 1 ke 2) =====
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}

if (!isset($_SESSION['laporan'])) {
    $_SESSION['laporan'] = [];
}

if (isset($_POST['tambah'])) {
    $data = [
        'lokasi' => $_POST['lokasi'],
        'masalah' => $_POST['masalah']
    ];

    $_SESSION['laporan'][] = $data;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bike Path Bandung</title>
</head>
<body>

<h2>Selamat datang di Bike Path 🚴‍♂️</h2>

<a href="logout.php">Logout</a>

<h3>Tambah Laporan Masalah Jalan</h3>

<form method="POST">
    Lokasi : <input type="text" name="lokasi"><br><br>

    Masalah :
    <select name="masalah">
        <option>Jalan Rusak</option>
        <option>Tidak Ada Jalur Sepeda</option>
        <option>Macet</option>
    </select><br><br>

    <button type="submit" name="tambah">Tambah</button>
</form>

<h3>Daftar Laporan</h3>

<!-- ===== SOAL 2: READ (TAMPIL DATA) ===== -->
<table border="1">
    <tr>
        <th>No</th>
        <th>Lokasi</th>
        <th>Masalah</th>
    </tr>

<?php
$no = 1;
foreach ($_SESSION['laporan'] as $lap) {
    echo "<tr>
            <td>$no</td>
            <td>{$lap['lokasi']}</td>
            <td>{$lap['masalah']}</td>
          </tr>";
    $no++;
}
?>

</table>

</body>
</html>