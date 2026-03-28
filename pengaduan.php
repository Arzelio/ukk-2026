<?php
include 'config/db.php';

$success = false;

if(isset($_POST['kirim'])){

    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $kategori = $_POST['kategori'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $ket = mysqli_real_escape_string($conn, $_POST['ket']);

    // Cek siswa sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");

    if(mysqli_num_rows($cek) == 0){
        mysqli_query($conn, "INSERT INTO siswa (nis, kelas) VALUES ('$nis','$kelas')");
    }

    // Insert pengaduan
    mysqli_query($conn, "INSERT INTO input_aspirasi 
        (nis, id_kategori, lokasi, ket) 
        VALUES 
        ('$nis','$kategori','$lokasi','$ket')");

    $success = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Pengaduan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container" style="max-width:600px;">

<h2>Buat Pengaduan</h2>

<?php if($success) { ?>
    <div style="background:rgba(0,255,100,0.2); padding:15px; border-radius:10px; margin-bottom:20px;">
        Pengaduan berhasil dikirim ✅ <br>
        Mengalihkan ke halaman cek status...
    </div>

    <script>
        setTimeout(function(){
            window.location.href='cek_status.php';
        },2000);
    </script>
<?php } ?>

<form method="POST">

    <label>NIS</label>
    <input type="text" name="nis" required>

    <label>Kelas</label>
    <input type="text" name="kelas" required>

    <label>Kategori</label>
    <select name="kategori" required>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM kategori");
        while($row = mysqli_fetch_assoc($data)){
            echo "<option value='".$row['id_kategori']."'>".$row['ket_kategori']."</option>";
        }
        ?>
    </select>

    <label>Lokasi</label>
    <input type="text" name="lokasi" required>

    <label>Keterangan</label>
    <textarea name="ket" required></textarea>

    <button type="submit" name="kirim" style="width:100%;">Kirim</button>

</form>

</div>

</body>
</html>