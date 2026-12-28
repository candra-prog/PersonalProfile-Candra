<?php
include 'database/connection.php';


function tambah($portfolio) {
    global $conn;
    //kirim data nama lengkap ke dalam kolom judul
    $judul =htmlspecialchars($portfolio['judul']);
    $deskripsi =htmlspecialchars($portfolio['deskripsi']);

    $gambar = uploadGambar();
    if(!$gambar){
        return false;
    }

    // uqery SQL untuk tambah data
    $query = "INSERT INTO portfolio_section (judul,gambar,deskripsi)
                VALUES ('$judul','$gambar','$deskripsi')";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah gambar sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file acak agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder 'img/' (pastikan folder ini sudah dibuat)
    move_uploaded_file($tmpName, '../asset/portfolio/' . $namaFileBaru);

    return $namaFileBaru;
}
    
