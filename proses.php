
<?php
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $ic = htmlspecialchars($_POST['ic'] ?? '');
    $telefon = htmlspecialchars($_POST['telefon'] ?? '');
    $alamat = htmlspecialchars($_POST['alamat'] ?? '');
    $jenis = htmlspecialchars($_POST['jenis'] ?? '');
    $tujuan = htmlspecialchars($_POST['tujuan'] ?? '');

    // Validate required fields
    if (empty($nama) || empty($ic) || empty($telefon) || empty($jenis)) {
        die("Sila lengkapkan semua maklumat yang diperlukan.");
    }

    // Store data in SESSION
    $_SESSION['nama'] = $nama;
    $_SESSION['ic'] = $ic;
    $_SESSION['telefon'] = $telefon;
    $_SESSION['alamat'] = $alamat;
    $_SESSION['jenis'] = $jenis;
    $_SESSION['tujuan'] = $tujuan;

    // Store data in COOKIE (1 day)
    setcookie("nama", $nama, time() + 86400, "/");
    setcookie("ic", $ic, time() + 86400, "/");

} else {
    die("Akses tidak dibenarkan.");
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Permohonan Berjaya</title>
</head>
<body>

<h2>Permohonan Berjaya Dihantar!</h2>

<h3>Maklumat Pemohon</h3>

<p>Nama: <?php echo $nama; ?></p>
<p>No. Kad Pengenalan: <?php echo $ic; ?></p>
<p>No. Telefon: <?php echo $telefon; ?></p>
<p>Alamat: <?php echo $alamat; ?></p>
<p>Jenis Permohonan: <?php echo $jenis; ?></p>
<p>Tujuan: <?php echo $tujuan; ?></p>

<hr>

<p>Data telah disimpan dalam PHP Session dan Cookie.</p>

<a href="index.html">Kembali ke Borang</a>

</body>
</html>
