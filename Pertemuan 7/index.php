<?php
include 'koneksi.php';

// Mengambil semua data mata kuliah
$query = mysqli_query($koneksi, 
    "SELECT * FROM matakuliah 
     ORDER BY semester ASC, kode_mk ASC"
);

// Menghitung total SKS
$total = mysqli_query($koneksi, 
    "SELECT SUM(sks) AS total_sks FROM matakuliah"
);

$data_total = mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 30px;
        }

        h2 {
            text-align: center;
            color: #164e63;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #164e63;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #e2e8f0;
        }

        .total {
            background-color: #164e63;
            color: white;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>DAFTAR MATA KULIAH</h2>

<table>
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>

    <?php
    $no = 1;

    while ($row = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['kode_mk']; ?></td>
        <td><?php echo $row['nama_mk']; ?></td>
        <td><?php echo $row['sks']; ?></td>
        <td><?php echo $row['semester']; ?></td>
        <td><?php echo $row['jenis']; ?></td>
        <td><?php echo $row['dosen_pengampu']; ?></td>
    </tr>
    <?php } ?>
</table>

<div class="total">
    Total Seluruh SKS:
    <?php echo $data_total['total_sks']; ?> SKS
</div>

</body>
</html>