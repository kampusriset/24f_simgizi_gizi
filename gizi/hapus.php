<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM menu_makanan WHERE id_menu='$id'");

header("Location: index.php");
?>