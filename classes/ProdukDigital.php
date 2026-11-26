<?php

require_once 'Produk.php';

class ProdukDigital extends Produk
{
    private string $formatFile;
    private float $ukuranMB;

    public function __construct(
        string $nama,
        float $hargaDasar,
        int $stok,
        string $formatFile,
        float $ukuranMB
    ) {
        parent::__construct($nama, $hargaDasar, $stok);
        $this->formatFile = $formatFile;
        $this->ukuranMB = max(0, $ukuranMB);
    }

    public function hitungHargaAkhir(): float
    {
        return $this->hitungHargaDenganPpn();
    }

    public function getDetail(): string
    {
        return "{$this->nama} [Digital - Format: {$this->formatFile}, Ukuran: {$this->ukuranMB} MB], Antrian saat ini : {$this->getStok()}";
    }
}
