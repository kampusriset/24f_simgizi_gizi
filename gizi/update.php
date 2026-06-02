<?php
include 'koneksi.php';

$id = $_POST['id'];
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
?>