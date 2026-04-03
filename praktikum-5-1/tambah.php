<?php
$file = fopen("catatan.txt", "a"); 
echo "<h3>Hasil tambah.php:</h3>";

if ($file) {
    $tambahan = "Ini adalah baris tambahan yang disisipkan melalui tambah.php.\n";
    fwrite($file, $tambahan);
    fclose($file);
    echo "Teks berhasil ditambahkan ke catatan.txt.";
} else {
    echo "Gagal membuka file catatan.txt untuk ditambahkan.";
}
?>