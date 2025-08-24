<?php
// index.php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nama = htmlspecialchars($_POST['nama']);
    $foto = $_FILES['foto'];

    // Upload foto
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($foto["name"]);
    move_uploaded_file($foto["tmp_name"], $target_file);

    // Simpan data ke JSON
    $data_file = 'data/absensi.json';
    $data = file_exists($data_file) ? json_decode(file_get_contents($data_file), true) : [];
    $data[] = ['nama'=>$nama, 'foto'=>$target_file, 'waktu'=>date('Y-m-d H:i:s')];
    file_put_contents($data_file, json_encode($data));

    echo "<script>alert('Absensi berhasil!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Absensi Siswa</title>
</head>
<body>
<h2>Form Absensi Siswa</h2>
<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="nama" required><br><br>
    Foto: <input type="file" name="foto" accept="image/*" required><br><br>
    <button type="submit">Kirim</button>
</form>
<script src="js/script.js"></script>
</body>
</html>
