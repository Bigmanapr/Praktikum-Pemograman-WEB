<?php
include "koneksi.php";
$query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Mahasiswa</title>
<style>
table { border-collapse: collapse; width: 80%; }
th, td { border: 1px solid #333; padding: 6px; }
th { background: #ddd; }
</style>
</head>
<body>
<h2>Daftar Mahasiswa</h2>
<?php
if (isset($_GET["status"])) {
    if ($_GET["status"] == "simpan") {
        echo "<p>Data berhasil disimpan.</p>";
    } elseif ($_GET["status"] == "ubah") {
        echo "<p>Data berhasil diubah.</p>";
    } elseif ($_GET["status"] == "tetap") {
        echo "<p>Tidak ada perubahan data.</p>";
    }
}
?>
<table>
<tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th>
<th>Email</th><th>Tanggal Lahir</th><th>Aksi</th></tr>
<?php
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
echo "<tr>";
echo "<td>" . $no++ . "</td>";
echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
echo "<td>" . htmlspecialchars($row["jurusan"]) . "</td>";
echo "<td>" . $row["angkatan"] . "</td>";
echo "<td>" . htmlspecialchars($row["email"] ?? "") . "</td>";
echo "<td>" . htmlspecialchars($row["tanggal_lahir"] ?? "") . "</td>";
echo "<td><a href='form_ubah.php?id=" . $row["id"] . "'>Edit</a></td>";
echo "</tr>";
}
?>
</table>
<p>Total: <?php echo mysqli_num_rows($result); ?> mahasiswa</p>
<p><a href="form_tambah.php">Tambah data</a></p>
</body>
</html>