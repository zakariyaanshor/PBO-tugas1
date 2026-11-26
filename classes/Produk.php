<?php

class Produk 
{
    public const PPN = 0.11;

    protected string $nama;
    private float $hargaDasar;
    private int $stok;

    public function __construct(string $nama, float $hargaDasar, int $stok)
    {
        $this->nama = $nama;
        $this->setHargaDasar($hargaDasar);
        $this->setStok($stok);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHargaDasar(): float
    {
        return $this->hargaDasar;
    }

    public function setHargaDasar(float $hargaDasar): void
    {
        if($hargaDasar < 0) {
            echo "Harga '{$this->nama}' tidak bisa kurang dari 0";
        } else {
            $this->hargaDasar = $hargaDasar;
        }
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function setStok(int $stok): void
    {
        if($stok <= 0 ){
            echo "Stok '{$this->nama}' tidak bisa kurang dari 0";
        } else {
            $this->stok = $stok;
        }
    }

    public function tambahStok(int $jumlah): bool
    {
        if($jumlah > $this->stok) {
            echo "Stok '{$this->nama}' bertambah : {$jumlah} stok saat ini : {$this->stok}/n";
            return false;
        } 
        if($jumlah <= 0) {
            echo "Jumlah penambahan stok tidak valid";
            return false;
        } else {
            $this->stok += $jumlah;
            return true;
        }
    }

    public function kurangiStok(int $jumlah): bool
    {
        if($jumlah > $this->stok) {
            echo "Stok '{$this->nama}' tidak cukup";
            return false;
        } 
        if($jumlah <= 0) {
            echo "Jumlah pengurangan stok tidak valid";
            return false;
        } else {
            $this->stok -= $jumlah;
            return true;
        }
    }

    public function hitungHargaDenganPpn(): float
    {
        return $this->hargaDasar + ($this->hargaDasar * self::PPN);
    }

    public function hitungHargaAkhir(): float
    {
        return $this->hitungHargaDenganPpn();
    }

    public function getDetail(): string
    {
        return $this->nama;
    }

    public function __destruct()
    {
        echo "Produk '{$this->nama}' telah dihapus dari memori.";
    }
}