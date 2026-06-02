<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Kandungan Gizi</h2>

<form method="POST" action="simpan.php">
    Nama Menu: <input type="text" name="nama_menu" required><br><br>
    Kalori: <input type="number" name="kalori" required><br><br>
    Protein: <input type="number" name="protein" required><br><br>
    Lemak: <input type="number" name="lemak" required><br><br>
    Karbohidrat: <input type="number" name="karbohidrat" required><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="index.php">Kembali</a>

</body>
</html>