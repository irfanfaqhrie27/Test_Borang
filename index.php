
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan</title>
   <link rel="stylesheet" href="styleFORM.css">
</head>
<body>

<div class="form-container">

    <div class="top-links">
        [Session] &nbsp;
        [Cookies] &nbsp;
        [MySQL]
    </div>

    <h2>Borang Permohonan</h2>

    <hr>

    <h3>Maklumat Pemohon</h3>

    <form action="process.php" method="POST">

        <label>Nama Penuh</label>
        <input type="text" id="nama" required>

        <label>No. Kad Pengenalan</label>
        <input type="text" id="ic" required>

        <label>No. Telefon</label>
        <input type="tel" id="telefon" required>

        <label>Alamat</label>
        <textarea id="alamat" rows="2"></textarea>

        <hr>

        <h3>Maklumat Permohonan</h3>

        <label>Jenis Permohonan</label>

        <input type="radio" name="jenis" value="Baharu" required>
        Baharu

        <br>

        <input type="radio" name="jenis" value="Pembaharuan">
        Pembaharuan

        <br>

        <input type="radio" name="jenis" value="Lain-lain">
        Lain-lain

        <label>Tujuan Permohonan</label>
        <textarea name="tujuan" id="tujuan"></textarea>

        <br>

        <button type="submit">Hantar</button>

    </form>

</div>

<script>
    function submitForm() {
        const nama = document.getElementById("nama").value;
        const ic = document.getElementById("ic").value;
        const telefon = document.getElementById("telefon").value;

        alert(
            "Permohonan Berjaya!\n\n" +
            "Nama: " + nama + "\n" +
            "No. KP: " + ic + "\n" +
            "Telefon: " + telefon
        );

        return false;
    }
</script>

</body>
</html>
