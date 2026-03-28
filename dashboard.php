<?php
session_start();
include 'config/db.php';

if($_SESSION['status_login'] != true){
    header("Location: login.php");
    exit;
}

$menunggu = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM input_aspirasi ia
    LEFT JOIN aspirasi a ON ia.id_pelaporan = a.id_pelaporan
    WHERE a.status IS NULL OR a.status='Menunggu'
"));

$proses = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM aspirasi 
    WHERE status='Proses'
"));

$selesai = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM aspirasi 
    WHERE status='Selesai'
"));

$data = mysqli_query($conn, "
    SELECT ia.id_pelaporan,
           ia.nis,
           s.kelas,
           k.ket_kategori,
           ia.lokasi,
           ia.ket,
           IFNULL(a.status, 'Menunggu') as status
    FROM input_aspirasi ia
    JOIN siswa s ON ia.nis = s.nis
    JOIN kategori k ON ia.id_kategori = k.id_kategori
    LEFT JOIN aspirasi a ON ia.id_pelaporan = a.id_pelaporan
    ORDER BY ia.id_pelaporan DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Dashboard Admin</h2>

<div style="margin-bottom:20px;">
    <a href="logout.php" class="button">Logout</a>
</div>

<div style="display:flex; gap:20px; flex-wrap:wrap;">
    <div class="card red">
        Menunggu <br>
        <strong><?= $menunggu['total']; ?></strong>
    </div>

    <div class="card orange">
        Proses <br>
        <strong><?= $proses['total']; ?></strong>
    </div>

    <div class="card green">
        Selesai <br>
        <strong><?= $selesai['total']; ?></strong>
    </div>
</div>

<hr style="margin:30px 0;">

<h3>Data Pengaduan</h3>

<table>
<tr>
    <th>NIS</th>
    <th>Kelas</th>
    <th>Kategori</th>
    <th>Lokasi</th>
    <th>Keterangan</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nis']; ?></td>
    <td><?= $row['kelas']; ?></td>
    <td><?= $row['ket_kategori']; ?></td>
    <td><?= $row['lokasi']; ?></td>
    <td><?= $row['ket']; ?></td>
    <td>
    <?php
        $status = $row['status'];

        if($status == 'Menunggu'){
            echo "<span style='color:orange;font-weight:600;'>Menunggu</span>";
        } 
        elseif($status == 'Proses'){
            echo "<span style='color:deepskyblue;font-weight:600;'>Proses</span>";
        } 
        elseif($status == 'Selesai'){
            echo "<span style='color:lightgreen;font-weight:600;'>Selesai</span>";
        } 
        elseif($status == 'Ditolak'){
            echo "<span style='color:red;font-weight:600;'>Ditolak</span>";
        }
    ?>
    </td>
    <td>
        <a href="proses.php?id=<?= $row['id_pelaporan']; ?>" class="button">Proses</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>