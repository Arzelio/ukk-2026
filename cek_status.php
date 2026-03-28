<?php
include 'config/db.php';

$data = null;
$nis_input = '';

if(isset($_POST['cek'])){
    $nis_input = mysqli_real_escape_string($conn, $_POST['nis']);

    $data = mysqli_query($conn, "
        SELECT ia.id_pelaporan,
               ia.lokasi,
               ia.ket,
               k.ket_kategori,
               IFNULL(a.status, 'Menunggu') as status,
               IFNULL(a.feedback, '-') as feedback
        FROM input_aspirasi ia
        JOIN kategori k ON ia.id_kategori = k.id_kategori
        LEFT JOIN aspirasi a ON ia.id_pelaporan = a.id_pelaporan
        WHERE ia.nis='$nis_input'
        ORDER BY ia.id_pelaporan DESC
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cek Status Pengaduan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Cek Status Pengaduan</h2>

<form method="POST">
    <label>Masukkan NIS:</label>
    <input type="text" name="nis" value="<?= $nis_input; ?>" required>
    <button type="submit" name="cek">Cek</button>
</form>

<br>

<?php if(isset($data)) { ?>

<?php if(mysqli_num_rows($data) > 0) { ?>

<table>
<tr>
    <th>Kategori</th>
    <th>Lokasi</th>
    <th>Keterangan</th>
    <th>Status</th>
    <th>Feedback</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['ket_kategori']; ?></td>
    <td><?= $row['lokasi']; ?></td>
    <td><?= $row['ket']; ?></td>
    <td>
        <?php
        if($row['status'] == 'Menunggu'){
            echo "<span style='color:orange;font-weight:600;'>Menunggu</span>";
        } elseif($row['status'] == 'Proses'){
            echo "<span style='color:deepskyblue;font-weight:600;'>Proses</span>";
        } elseif($row['status'] == 'Selesai'){
            echo "<span style='color:lightgreen;font-weight:600;'>Selesai</span>";
        } elseif($row['status'] == 'Ditolak'){
            echo "<span style='color:red;font-weight:600;'>Ditolak</span>";
        }
        ?>
    </td>
    <td><?= $row['feedback']; ?></td>
</tr>
<?php } ?>

</table>

<?php } else { ?>

<p style="margin-top:20px;">Data tidak ditemukan untuk NIS tersebut.</p>

<?php } ?>

<?php } ?>

</div>

</body>
</html>