
<?php
declare(strict_types=1);

// LAB 5 — Inheritance & overriding

// CLASS INDUK
class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajiPokok
    ) {}

    // Method yang dapat dioverride oleh class anak
    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    // Final: tidak boleh dioverride oleh class anak
    final public function info(): string
    {
        return $this->nama . ": Rp" .
            number_format($this->hitungGaji(), 0, ',', '.');
    }
}

// CLASS GURU
class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        $tunjangan = $this->jamMengajar * 50000;

        return parent::hitungGaji() + $tunjangan;
    }
}

// CLASS STAF
class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

// CLASS HONORER
class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        private float $gajiPerJam,
        private int $jamKerja
    ) {
        parent::__construct($nama, 0);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

// CLASS SEKOLAH (KOMPOSISI)
class Sekolah
{
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    public function tampilkanPegawai(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . PHP_EOL;
        }
    }
}

// PROGRAM UTAMA
$sekolah = new Sekolah();

// Membuat objek pegawai
$guru = new Guru("Pak Rahman", 4000000, 24);
$staf = new Staf("Pak Kamispul", 3500000, 500000);
$honorer = new Honorer("Pak Ahmad", 50000, 80);

// Menambahkan pegawai ke sekolah
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan informasi pegawai
echo "=== DAFTAR PEGAWAI SEKOLAH ===\n";
$sekolah->tampilkanPegawai();

// Menampilkan total gaji
echo "--------------------------------\n";
echo "Total Gaji: Rp" .
    number_format($sekolah->totalGaji(), 0, ',', '.') . PHP_EOL;
