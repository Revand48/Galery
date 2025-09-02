<?php
include 'config.php';

function tambahFoto($conn, $data, $file)
{
    $nama      = mysqli_real_escape_string($conn, $data['nama_foto']);
    $tanggal   = date('Y-m-d'); 
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);

    // Upload foto
    $filename = $file['foto']['name'];
    $tmp_name = $file['foto']['tmp_name'];
    $folder   = "uploads/" . $filename;

    if (!empty($filename) && move_uploaded_file($tmp_name, $folder)) {
        $query = "INSERT INTO galeri (nama_foto, tanggal, deskripsi, file_foto) 
                  VALUES ('$nama', '$tanggal', '$deskripsi', '$filename')";
        return mysqli_query($conn, $query);
    } else {
        return false;
    }
}

function editFoto($conn, $data, $file)
{
    $id        = $data['id'];
    $nama      = mysqli_real_escape_string($conn, $data['nama_foto']);
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);

    $filename = $file['foto']['name'];
    $tmp_name = $file['foto']['tmp_name'];

    if (!empty($filename)) {
        $folder = "uploads/" . $filename;
        move_uploaded_file($tmp_name, $folder);
        $query = "UPDATE galeri 
                  SET nama_foto='$nama', deskripsi='$deskripsi', file_foto='$filename' 
                  WHERE id=$id";
    } else {
        $query = "UPDATE galeri 
                  SET nama_foto='$nama', deskripsi='$deskripsi' 
                  WHERE id=$id";
    }

    return mysqli_query($conn, $query);
}

function hapusFoto($conn, $id)
{
    $result = mysqli_query($conn, "SELECT file_foto FROM galeri WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    $file = "uploads/" . $row['file_foto'];

    $query = mysqli_query($conn, "DELETE FROM galeri WHERE id=$id");

    if (file_exists($file)) {
        unlink($file);
    }

    return $query;
}
?>