<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$edit = false;
$id_edit = "";
$nama_menu = "";
$kalori = "";
$protein = "";
$lemak = "";
$karbohidrat = "";

/* =========================
   EDIT DATA
========================= */

if (isset($_GET['edit'])) {

    $edit = true;
    $id_edit = $_GET['edit'];

    $ambil = mysqli_query($conn, "
        SELECT * FROM kandungan_gizi
        JOIN menu_makanan
        ON kandungan_gizi.id_menu = menu_makanan.id_menu
        WHERE menu_makanan.id_menu='$id_edit'
    ");

    $row = mysqli_fetch_assoc($ambil);

    $nama_menu   = $row['nama_menu'];
    $kalori      = $row['kalori'];
    $protein     = $row['protein'];
    $lemak       = $row['lemak'];
    $karbohidrat = $row['karbohidrat'];
}

/* =========================
   SORTING
========================= */

$order = "";

if (isset($_GET['sort'])) {

    $sort = $_GET['sort'];

    if ($sort == 'kalori_asc') {
        $order = "ORDER BY kalori ASC";
    }

    elseif ($sort == 'kalori_desc') {
        $order = "ORDER BY kalori DESC";
    }

    elseif ($sort == 'protein_desc') {
        $order = "ORDER BY protein DESC";
    }

    elseif ($sort == 'protein_asc') {
        $order = "ORDER BY protein ASC";
    }

    elseif ($sort == 'lemak_asc') {
        $order = "ORDER BY lemak ASC";
    }

    elseif ($sort == 'lemak_desc') {
        $order = "ORDER BY lemak DESC";
    }

    elseif ($sort == 'karbo_asc') {
        $order = "ORDER BY karbohidrat ASC";
    }

    elseif ($sort == 'karbo_desc') {
        $order = "ORDER BY karbohidrat DESC";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Kandungan Gizi</title>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f1f5f9;
    }

    /* NAVBAR */

    .navbar {
        background: #2563eb;
        color: white;
        padding: 18px 30px;
        font-size: 28px;
        font-weight: bold;
    }

    /* CONTAINER */

    .container {
        width: 95%;
        margin: 20px auto;
    }

    h1 {
        font-size: 38px;
        margin-bottom: 10px;
        color: #111827;
    }

    p {
        color: #6b7280;
        margin-bottom: 25px;
    }

    /* CARD */

    .card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 20px;
    }

    .card-header {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        padding: 10px 25px;
        font-size: 24px;
        font-weight: bold;
    }

    .card-body {
        padding: 15px;
    }

    /* FORM */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-top: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 15px;
        font-weight: bold;
        color: #374151;
    }

    .form-group input {
        width: 100%;
        padding: 8px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        font-size: 12px;
    }

    .form-group input:focus {
        outline: none;
        border-color: #c0d1f4;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    /* BUTTON */

    .btn {
        margin-top: 20px;
        background: #16a34a;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 15px;
        font-weight: bold;
    }

    .btn:hover {
        background: #15803d;
    }

    .btn-cancel {
        background: #6b7280;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        margin-left: 10px;
        font-weight: bold;
    }

    .btn-cancel:hover {
        background: #4b5563;
    }

    /* TABLE */

    .table-card {
        padding: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #111827;
        padding: 10px;
        text-align: center;
        color: white;
        font-size: 15px;
        font-weight: bold;
        margin-top: 10px;
    }

    th a {
        color: white;
        text-decoration: none;
        font-size: 15px;
        font-weight: bold;
        display: block;
        transition: 0.3s;
    }

    th a:hover {
        color: #93c5fd;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
        color: #374151;
        font-size: 15px;
        margin-top: 30px;
    }

    td:nth-child(2) {
        text-align: left;
        font-weight: bold;
        color: #111827;
    }

    tr:nth-child(even) {
        background: #f8fafc;
    }

    tr:hover {
        background: #b4cbf6;
        transition: 0.3s;
    }

    /* AKSI */

    .aksi {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .edit,
    .hapus {
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
    }

    .edit {
        background: #facc15;
        color: #111827;
    }

    .edit:hover {
        background: #eab308;
    }

    .hapus {
        background: #ef4444;
        color: white;
    }

    .hapus:hover {
        background: #dc2626;
    }

    /* RESPONSIVE */

    @media(max-width: 900px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .aksi {
            flex-direction: column;
        }
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">
    SIM GIZI

    <a href="logout.php"
       style="
       float:right;
       color:white;
       text-decoration:none;
       font-size:18px;">
       Logout
    </a>
</div>

    <div class="container">

        <h1> Kandungan Gizi</h1>
        <p>Kelola data kandungan gizi makanan pada SIM GIZI.</p>

        <!-- FORM -->

        <div class="card">

            <div class="card-header">
                <?= $edit ? 'Edit Data Gizi' : 'Tambah Data Gizi' ?>
            </div>

            <div class="card-body">

                <form method="POST" action="<?= $edit ? 'update.php' : 'simpan.php' ?>">

                    <?php if($edit): ?>
                    <input type="hidden" name="id" value="<?= $id_edit ?>">
                    <?php endif; ?>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Menu Makanan</label>

                            <input type="text" name="nama_menu" value="<?= $nama_menu ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Kalori</label>

                            <input type="number" name="kalori" value="<?= $kalori ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Protein</label>

                            <input type="number" name="protein" value="<?= $protein ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Lemak</label>

                            <input type="number" name="lemak" value="<?= $lemak ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Karbohidrat</label>

                            <input type="number" name="karbohidrat" value="<?= $karbohidrat ?>" required>
                        </div>

                    </div>

                    <button class="btn" type="submit">
                        <?= $edit ? 'Update' : 'Simpan' ?>
                    </button>

                    <?php if($edit): ?>

                    <a href="index.php" class="btn-cancel">
                        Batal
                    </a>

                    <?php endif; ?>

                </form>

            </div>
        </div>
        <h3> Data Kandungan Gizi</h3>
        <!-- TABLE -->

        <div class="card table-card">


            <table>

                <tr>

                    <th>No</th>

                    <th>Menu Makanan</th>

                    <th>
                        <a href="?sort=kalori_asc">
                            Kalori
                        </a>
                    </th>

                    <th>
                        <a href="?sort=protein_desc">
                            Protein
                        </a>
                    </th>

                    <th>
                        <a href="?sort=lemak_asc">
                            Lemak
                        </a>
                    </th>

                    <th>
                        <a href="?sort=karbo_desc">
                            Karbohidrat
                        </a>
                    </th>

                    <th>Aksi</th>

                </tr>

                <?php

                $no = 1;

                $query = mysqli_query($conn, "
                    SELECT * FROM kandungan_gizi
                    JOIN menu_makanan
                    ON kandungan_gizi.id_menu = menu_makanan.id_menu
                    $order
                ");

                while($data = mysqli_fetch_assoc($query)) {

                ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $data['nama_menu'] ?></td>

                    <td><?= $data['kalori'] ?></td>

                    <td><?= $data['protein'] ?></td>

                    <td><?= $data['lemak'] ?></td>

                    <td><?= $data['karbohidrat'] ?></td>

                    <td>

                        <div class="aksi">

                            <a class="edit" href="index.php?edit=<?= $data['id_menu'] ?>">
                                Edit
                            </a>

                            <a class="hapus" href="hapus.php?id=<?= $data['id_menu'] ?>"
                                onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </a>

                        </div>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</body>

</html>