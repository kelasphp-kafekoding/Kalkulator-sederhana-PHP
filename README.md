# Kalkulator Sederhana PHP

Project kalkulator sederhana menggunakan PHP dasar untuk pemula.

## Penjelasan Materi

### 1. Variabel
Variabel digunakan untuk menyimpan data/nilai. Di PHP, variabel diawali dengan tanda `$`.

```php
$angka1 = 10;
$angka2 = 5;
```

### 2. Operasi Matematika Dasar

PHP mendukung operasi matematika dasar:

- **Penjumlahan (+)**: Menjumlahkan dua angka
  ```php
  $tambah = $angka1 + $angka2;  // 10 + 5 = 15
  ```

- **Pengurangan (-)**: Mengurangi angka pertama dengan angka kedua
  ```php
  $kurang = $angka1 - $angka2;  // 10 - 5 = 5
  ```

- **Perkalian (*)**: Mengalikan dua angka
  ```php
  $kali = $angka1 * $angka2;    // 10 × 5 = 50
  ```

- **Pembagian (/)**: Membagi angka pertama dengan angka kedua
  ```php
  $bagi = $angka1 / $angka2;    // 10 ÷ 5 = 2
  ```

### 3. Echo
`echo` digunakan untuk menampilkan output ke layar.

```php
echo "<p>$angka1 + $angka2 = $tambah</p>";
```

Variabel di dalam string bisa langsung ditampilkan nilainya.

## Cara Mengubah Angka

Buka file `index.php` dan ubah nilai variabel:

```php
$angka1 = 20;  // Ubah angka pertama
$angka2 = 4;   // Ubah angka kedua
```

Simpan file dan refresh browser untuk melihat hasil perhitungan baru.
