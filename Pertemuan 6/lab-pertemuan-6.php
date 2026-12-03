<?php
declare(strict_types=1);

// LAB 6 — Abstraction & Polymorphism

// ABSTRACT CLASS
abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;

    abstract public function nama(): string;

    public function deskripsi(): string
    {
        return sprintf(
            "%s: luas %.2f, keliling %.2f",
            $this->nama(),
            $this->luas(),
            $this->keliling()
        );
    }
}

// CLASS LINGKARAN
class Lingkaran extends BangunDatar
{
    public function __construct(private float $r) {}

    public function luas(): float
    {
        return M_PI * ($this->r ** 2);
    }

    public function keliling(): float
    {
        return 2 * M_PI * $this->r;
    }

    public function nama(): string
    {
        return "Lingkaran";
    }
}

// CLASS PERSEGI
class Persegi extends BangunDatar
{
    public function __construct(private float $sisi) {}

    public function luas(): float
    {
        return $this->sisi ** 2;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }

    public function nama(): string
    {
        return "Persegi";
    }
}

// CLASS PERSEGI PANJANG
class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {}

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }

    public function nama(): string
    {
        return "Persegi Panjang";
    }
}

// INTERFACE NOTIFIKASI
interface Notifikasi
{
    public function kirim(string $pesan): string;
}

// CLASS EMAIL
class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email terkirim: " . $pesan;
    }
}

// CLASS WHATSAPP
class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "WhatsApp terkirim: " . $pesan;
    }
}

// CLASS SMS
class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "SMS terkirim: " . $pesan;
    }
}

// FUNCTION POLYMORPHISM
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $item) {
        if (!$item instanceof Notifikasi) {
            throw new InvalidArgumentException(
                "Semua item harus mengimplementasikan interface Notifikasi."
            );
        }

        $hasil[] = $item->kirim($pesan);
    }

    return $hasil;
}

// PROGRAM UTAMA

echo "=== BANGUN DATAR ===\n";

$bangun = [
    new Lingkaran(7),
    new Persegi(4),
    new PersegiPanjang(8, 5)
];

foreach ($bangun as $b) {
    echo $b->deskripsi() . PHP_EOL;
}

echo "\n=== NOTIFIKASI ===\n";

$daftarNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS()
];

$hasil = kirimSemua(
    $daftarNotifikasi,
    "Selamat datang di sistem sekolah!"
);

foreach ($hasil as $pesan) {
    echo $pesan . PHP_EOL;
}
