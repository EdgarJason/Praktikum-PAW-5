<?php
$file = fopen("data.txt", "r");
echo "<h3>Hasil baca_teks_v2.php:</h3>";

if ($file) {
    while (($baris = fgets($file)) !== false) {
        echo $baris . "<br>";
    }
    fclose($file);
} else {
    echo "Gagal membuka file data.txt.";
}
?>