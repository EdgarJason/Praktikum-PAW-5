<?php
$file = 'catatan.txt';
$teks = "Ini adalah baris pertama yang ditulis melalui tulis.php.\n";

$hasil = file_put_contents($file, $teks);

if ($hasil !== false) {
    echo "Berhasil menulis data ke catatan.txt sebesar $hasil byte.";
} else {
    echo "Gagal menulis ke file catatan.txt.";
}
?>