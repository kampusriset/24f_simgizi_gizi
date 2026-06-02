<?php
include 'koneksi.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nama_menu = $_POST['nama_menu'];
    $kalori = $_POST['kalori'];
    $protein = $_POST['protein'];
    $lemak = $_POST['lemak'];
    $karbohidrat = $_POST['karbohidrat'];

    mysqli_query($conn, "UPDATE menu_makanan SET nama_menu='$nama_menu' WHERE id_menu='$id'");

    mysqli_query($conn, "UPDATE kandungan_gizi SET 
        kalori='$kalori',
        protein='$protein',
        lemak='$lemak',
        karbohidrat='$karbohidrat'
        WHERE id_menu='$id'");

    header("Location: index.php");
}

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kandungan_gizi 
JOIN menu_makanan ON kandungan_gizi.id_menu = menu_makanan.id_menu
WHERE menu_makanan.id_menu='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .container {
            width: 95%;
            margin: 20px auto;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
            padding: 25px;
        }

        .judul {
            background: #0d6efd;
            color: white;
            padding: 15px 20px;
            font-size: 28px;
            font-weight: bold;
            border-radius: 10px 10px 0 0;
            margin: -25px -25px 20px -25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 20px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 18px;
        }

        .btn {
            margin-top: 20px;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
            text-decoration: none;
        }

        .update {
            background: #ffc107;
            color: black;
        }

        .batal {
            background: #6c757d;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="judul">Edit Data</div>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_menu" value="<?= $data['nama_menu'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Kalori</label>
                    <input type="number" name="kalori" value="<?= $data['kalori'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Protein</label>
                    <input type="number" name="protein" value="<?= $data['protein'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Lemak</label>
                    <input type="number" name="lemak" value="<?= $data['lemak'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Karbohidrat</label>
                    <input type="number" name="karbohidrat" value="<?= $data['karbohidrat'] ?>" required>
                </div>
            </div>

            <button type="submit" name="update" class="btn update">Update</button>
            <a href="index.php" class="btn batal">Batal</a>
        </form>
    </div>
</div>

</body>
</html>