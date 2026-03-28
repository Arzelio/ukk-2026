<?php
session_start();
include 'config/db.php';

if($_SESSION['status_login'] != true){
    header("Location: login.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data aspirasi jika sudah ada
$data = mysqli_query($conn, "
    SELECT a.status, a.feedback
    FROM aspirasi a
    WHERE a.id_pelaporan='$id'
");

$current = mysqli_fetch_assoc($data);

$current_status = $current['status'] ?? 'Menunggu';
$current_feedback = $current['feedback'] ?? '';

if(isset($_POST['update'])){

    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    $cek = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_pelaporan='$id'");

    if(mysqli_num_rows($cek) > 0){
        mysqli_query($conn, "
            UPDATE aspirasi 
            SET status='$status', feedback='$feedback'
            WHERE id_pelaporan='$id'
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO aspirasi (id_pelaporan, id_kategori, status, feedback)
            SELECT id_pelaporan, id_kategori, '$status', '$feedback'
            FROM input_aspirasi
            WHERE id_pelaporan='$id'
        ");
    }

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proses Pengaduan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container" style="max-width:500px;">

<h2>Proses Pengaduan</h2>

<form method="POST">

    <label>Status</label>
    <select name="status">
        <option value="Menunggu" <?= $current_status == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
        <option value="Proses" <?= $current_status == 'Proses' ? 'selected' : ''; ?>>Proses</option>
        <option value="Selesai" <?= $current_status == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
        <option value="Ditolak" <?= $current_status == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
    </select>

    <label>Feedback</label>
    <textarea name="feedback"><?= $current_feedback; ?></textarea>

    <button type="submit" name="update" style="width:100%;">Update</button>

</form>

</div>

</body>
</html>