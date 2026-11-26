# Sistem Kasir & Katalog Jasa Merchandise (PHP OOP CLI)

Projek berbasis CLI (*Command Line Interface*) untuk mengelola katalog, stok/antrean, dan estimasi harga akhir produk jasa merchandise (seperti softfile vector dan gantungan kunci custom) menggunakan konsep *Object-Oriented Programming* (OOP) di PHP.

## Identitas Mahasiswa
* **Nama:** Dede Zakaria Al Anshor
* **NIM:** 251160299

## Struktur Folder
```text
.
├── classes/
│   ├── Produk.php
│   ├── ProdukDigital.php
│   └── ProdukFisik.php
├── index.php
└── README.md
```

## Penjelasan File
classes/Produk.php: Parent class yang mendefinisikan konstanta pajak (PPN = 0.11), properti terenkapsulasi ($nama, $hargaDasar, $stok), konstruktor dan destruktor (__construct & __destruct), validasi perubahan harga dan stok (setHargaDasar, setStok, tambahStok, kurangiStok), serta perhitungan harga dengan PPN dan harga akhir dasar.

classes/ProdukDigital.php: Child class turunan Produk untuk produk digital/jasa softfile (contoh: jasa edit foto ke vector) dengan tambahan properti $formatFile dan $ukuranMB, serta override hitungHargaAkhir() (tanpa ongkir fisik) dan getDetail().

classes/ProdukFisik.php: Child class turunan Produk untuk produk fisik (contoh: gantungan kunci custom akrilik/karet) dengan tambahan properti $beratKg, $ongkirPerKg, dan $bahan, method hitungOngkir(), serta override hitungHargaAkhir() (PPN + ongkir) dan getDetail().

index.php: Entry point aplikasi CLI yang menginisialisasi daftar produk, menyediakan fungsi bantuan input/format rupiah, dan menjalankan menu interaktif untuk cek stok, cek harga akhir, mengurangi stok, menambah stok, dan keluar aplikasi.

## Cara Menjalankan Skrip Melalui Terminal / CMD
Buka Terminal / CMD / PowerShell dan arahkan ke folder projek:

```
cd path/ke/folder-projek
Jalankan file index.php menggunakan PHP CLI:
```

```
php index.php
Pilih menu angka (1–4 atau 0 untuk keluar) sesuai aksi yang ingin diuji.
```
