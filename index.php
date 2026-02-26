<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>

    <?php
    // Variabel untuk menyimpan angka
    $angka1 = 10;
    $angka2 = 5;

    // Operasi Penjumlahan
    $tambah = $angka1 + $angka2;
    echo "<p>$angka1 + $angka2 = $tambah</p>";

    // Operasi Pengurangan
    $kurang = $angka1 - $angka2;
    echo "<p>$angka1 - $angka2 = $kurang</p>";

    // Operasi Perkalian
    $kali = $angka1 * $angka2;
    echo "<p>$angka1 × $angka2 = $kali</p>";

    // Operasi Pembagian
    $bagi = $angka1 / $angka2;
    echo "<p>$angka1 ÷ $angka2 = $bagi</p>";
    ?>

</body>
</html>
