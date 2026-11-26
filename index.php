<?php

require_once __DIR__ . '/classes/ProdukFisik.php';
require_once __DIR__ . '/classes/ProdukDigital.php';

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function inputTeks(string $prompt): string
{
    echo $prompt;
    $line = fgets(STDIN);
    return $line === false ? '' : trim($line);
}

function inputInt(string $prompt): int
{
    return (int) inputTeks($prompt);
}

function tampilkanDaftarProduk(array $daftarProduk): void
{
    echo "\n--- Daftar Jasa & Merchandise ---\n";
    foreach ($daftarProduk as $index => $produk) {
        $nomor = $index + 1;
        echo "{$nomor}. " . $produk->getDetail() . "\n";
    }
}

function pilihProduk(array $daftarProduk): ?Produk
{
    tampilkanDaftarProduk($daftarProduk);
    $pilihan = inputInt("Pilih nomor produk: ");
    $idx = $pilihan - 1;

    if (!isset($daftarProduk[$idx])) {
        echo "[!] Pilihan produk tidak valid.\n";
        return null;
    }

    return $daftarProduk[$idx];
}

// Inisialisasi data produk
$daftarProduk = [
    new ProdukDigital("Jasa Edit Foto ke Vector (Softfile)", 75000, 20, "SVG & AI", 12.5),
    new ProdukFisik("Gantungan Kunci Custom Akrilik 2 Sisi", 18000, 100, 0.3, 10000, "Akrilik 3mm"),
    new ProdukFisik("Gantungan Kunci Karet Custom", 22000, 60, 0.08, 10000, "Rubber/PVC"),
];

while (true) {
    echo "\n========================================\n";
    echo "       MENU KASIR & KATALOG MERCH\n";
    echo "========================================\n";
    echo "1. Cek Stok Produk\n";
    echo "2. Cek Harga Akhir (Termasuk PPN & Ongkir)\n";
    echo "3. Kurangi Stok (Simulasi Pesanan)\n";
    echo "4. Tambah Stok\n";
    echo "0. Keluar\n";

    $menu = inputTeks("Pilih aksi [0-4]: ");

    switch ($menu) {
        case '1':
            $produk = pilihProduk($daftarProduk);
            if ($produk !== null) {
                echo "-> Stok '{$produk->getNama()}': " . $produk->getStok() . " unit\n";
            }
            break;

        case '2':
            $produk = pilihProduk($daftarProduk);
            if ($produk !== null) {
                echo "-> Detail      : " . $produk->getDetail() . "\n";
                echo "-> Harga Dasar : " . formatRupiah($produk->getHargaDasar()) . "\n";
                echo "-> + PPN (" . (Produk::PPN * 100) . "%): " . formatRupiah($produk->hitungHargaDenganPpn()) . "\n";
                if ($produk instanceof ProdukFisik) {
                    echo "-> Ongkir      : " . formatRupiah($produk->hitungOngkir()) . "\n";
                }
                echo "-> Harga Akhir : " . formatRupiah($produk->hitungHargaAkhir()) . "\n";
            }
            break;

        case '3':
            $produk = pilihProduk($daftarProduk);
            if ($produk !== null) {
                $jumlah = inputInt("Jumlah yang ingin dikurangi: ");
                $produk->kurangiStok($jumlah);
            }
            break;

        case '4':
            $produk = pilihProduk($daftarProduk);
            if ($produk !== null) {
                $jumlah = inputInt("Jumlah yang ingin ditambah: ");
                $produk->tambahStok($jumlah);
            }
            break;

        case '0':
            echo "\nMenutup aplikasi...\n";
            $daftarProduk = [];
            exit(0);

        default:
            echo "[!] Menu tidak dikenali. Silakan pilih 0 sampai 4.\n";
            break;
    }
}