<?php
include 'koneksi.php';

$nama_menu = $_POST['nama_menu'];
$kalori = $_POST['kalori'];
$protein = $_POST['protein'];
$lemak = $_POST['lemak'];
$karbohidrat = $_POST['karbohidrat'];

mysqli_query($conn, "INSERT INTO menu_makanan (nama_menu) VALUES ('$nama_menu')");
$id_menu = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO kandungan_gizi (id_menu, kalori, protein, lemak, karbohidrat)
VALUES ('$id_menu', '$kalori', '$protein', '$lemak', '$karbohidrat')");

header("Location: index.php");
?>