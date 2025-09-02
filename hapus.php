<?php
include 'config.php';
include 'functions.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if (hapusFoto($conn, $id)) {
        header("Location: data_gambar.php?status=hapus_sukses");
    } else {
        header("Location: data_gambar.php?status=hapus_gagal");
    }
}
