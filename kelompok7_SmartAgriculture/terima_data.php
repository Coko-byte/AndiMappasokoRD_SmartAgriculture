<?php
date_default_timezone_set('Asia/Makassar');
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan amankan data yang dikirim dari ESP32
    $node  = mysqli_real_escape_string($conn, $_POST['node']);
    $jarak = mysqli_real_escape_string($conn, $_POST['jarak']);
    $water = mysqli_real_escape_string($conn, $_POST['water']);
    $soil  = mysqli_real_escape_string($conn, $_POST['soil']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);

    // JIKA DATA REALTIME (Mengubah baris NODE_TANGKI_2 yang sudah ada)
    if ($jenis == "realtime") {
        $query = "UPDATE tb_monitoring 
                  SET jarak_cm='$jarak', water_percent='$water', soil_percent='$soil', waktu_update=NOW() 
                  WHERE nama_node='$node'";
        
        if (mysqli_query($conn, $query)) {
            echo "Sukses: Data Realtime Terupdate!";
        } else {
            echo "Error Realtime: " . mysqli_error($conn);
        }
    } 
    
    // JIKA DATA RIWAYAT (Membuat baris baru untuk rekam jejak grafik)
    else if ($jenis == "riwayat") {
        $query = "INSERT INTO tb_riwayat (nama_node, jarak_cm, water_percent, soil_percent, waktu) 
                  VALUES ('$node', '$jarak', '$water', '$soil', NOW())";
        
        if (mysqli_query($conn, $query)) {
            echo "Sukses: Riwayat Baru Tersimpan!";
        } else {
            echo "Error Riwayat: " . mysqli_error($conn);
        }
    }
} else {
    echo "Metode request harus POST!";
}
?>