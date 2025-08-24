<?php
$data_file = 'data/absensi.json';
$data = file_exists($data_file) ? json_decode(file_get_contents($data_file), true) : [];
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Daftar Hadir Siswa</title>
</head>
<body>
<h2>Daftar Hadir Siswa</h2>
<table border="1" cellpadding="5" cellspacing="0">
<tr><th>Nama</th><th>Foto</th><th>Waktu</th></tr>
<?php foreach($data as $item): ?>
<tr>
<td><?php echo $item['nama']; ?></td>
<td><img src="<?php echo $item['foto']; ?>" width="100"></td>
<td><?php echo $item['waktu']; ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
