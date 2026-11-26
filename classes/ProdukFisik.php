<?php

require_once 'Produk.php';

class ProdukFisik extends Produk
{
    private float $beratKg;
    private float $ongkirPerKg;
    private string $bahan;

    public function __construct(
        string $nama,
        float $hargaDasar,
        int $stok,
        float $beratKg,
        float $ongkirPerKg,
        string $bahan
    ) {
        parent::__construct($nama, $hargaDasar, $stok);
        $this->beratKg = max(0, $beratKg);
        $this->ongkirPerKg = max(0, $ongkirPerKg);
        $this->bahan = $bahan;
    }

    public function getBeratKg(): float
    {
        return $this->beratKg;
    }

    public function getBahan(): string
    {
        return $this->bahan;
    }

    public function hitungOngkir(): float
    {
        return $this->beratKg * $this->ongkirPerKg;
    }

    public function hitungHargaAkhir(): float
    {
        return $this->hitungHargaDenganPpn() + $this->hitungOngkir();
    }
    
    public function getDetail(): string
    {
        return "{$this->nama} [Fisik - Bahan: {$this->bahan}, stok : {$this->getStok()}]";
    }
}