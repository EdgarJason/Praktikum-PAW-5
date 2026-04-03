<?php
$file = 'data.txt';
if (file_exists($file)) {
    $isi = file_get_contents($file);
    echo "<h3>Hasil baca_teks_v1.php:</h3>";
    echo nl2br($isi); 
} else {
    echo "File data.txt tidak ditemukan.";
}
?>