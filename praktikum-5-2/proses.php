<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $nim = htmlspecialchars($_POST['nim']);
    $email = htmlspecialchars($_POST['email']);

    $data_simpan = "Nama: " . $nama . " | NIM: " . $nim . " | Email: " . $email . "\n";
    
    $file = fopen("database.txt", "a"); 
    
    if ($file) {
        fwrite($file, $data_simpan);
        fclose($file);
        echo "<h3>Data Berhasil Disimpan!</h3>";
        echo "Nama: " . $nama . "<br>";
        echo "NIM: " . $nim . "<br>";
        echo "Email: " . $email . "<br>";
    } else {
        echo "<h3>Gagal menyimpan data. Pastikan folder memiliki hak akses (permission) yang benar.</h3>";
    }
} else {
    echo "Akses tidak sah.";
}
?>