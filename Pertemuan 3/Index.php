
<?php

// LAB 3 — ENKAPSULASI

// =====================================
// CLASS REKENING
// =====================================

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    // Constructor
    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    // Method setor
    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;

        $this->riwayat[] = "Setor: Rp " .
            number_format($jumlah, 0, ',', '.');

        return true;
    }

    // Method tarik
    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;

        $this->riwayat[] = "Tarik: Rp " .
            number_format($jumlah, 0, ',', '.');

        return true;
    }

    // Method transfer
    public function transfer(
        Rekening $tujuan,
        float $jumlah
    ): bool {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer ke rekening " .
            $tujuan->nomor . ": Rp " .
            number_format($jumlah, 0, ',', '.');

        $tujuan->riwayat[] = "Transfer dari rekening " .
            $this->nomor . ": Rp " .
            number_format($jumlah, 0, ',', '.');

        return true;
    }

    // Getter saldo
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    // Getter riwayat
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    // Getter nomor
    public function getNomor(): string
    {
        return $this->nomor;
    }

    // Getter pemilik
    public function getPemilik(): string
    {
        return $this->pemilik;
    }
}


// =====================================
// CLASS SISWA
// =====================================

class Siswa
{
    private int $nilai = 0;

    // Setter nilai dengan validasi
    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            echo "Nilai harus berada di antara 0-100!\n";
            return;
        }

        $this->nilai = $nilai;
    }

    // Getter nilai
    public function getNilai(): int
    {
        return $this->nilai;
    }
}


// =====================================
// PENGUJIAN REKENING
// =====================================

echo "===== DATA REKENING =====\n";

$a = new Rekening("001", "rahman");
$b = new Rekening("002", "Kamispul");

$a->setor(100000);
$a->setor(50000);
$a->tarik(20000);
$a->transfer($b, 30000);

echo "Pemilik: " . $a->getPemilik() . "\n";
echo "Nomor: " . $a->getNomor() . "\n";
echo "Saldo Andi: Rp " .
    number_format($a->getSaldo(), 0, ',', '.') . "\n";

echo "Saldo Budi: Rp " .
    number_format($b->getSaldo(), 0, ',', '.') . "\n";

echo "\nRiwayat Transaksi Andi:\n";

foreach ($a->getRiwayat() as $transaksi) {
    echo "- " . $transaksi . "\n";
}


// =====================================
// PENGUJIAN SISWA
// =====================================

echo "\n===== DATA NILAI SISWA =====\n";

$s = new Siswa();

$s->setNilai(85);

echo "Nilai siswa: " . $s->getNilai() . "\n";

// Contoh nilai tidak valid
$s->setNilai(150);

echo "Nilai setelah validasi: " . $s->getNilai() . "\n";


// =====================================
// CONTOH AKSES ILEGAL
// =====================================

// Contoh 1: Tidak boleh mengakses saldo secara langsung
// echo $a->saldo;

// Contoh 2: Tidak boleh mengubah nilai secara langsung
// $s->nilai = 150;

?>
