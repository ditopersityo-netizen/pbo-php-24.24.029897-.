<?php
// LAB 10 — Agregasi

// 1. Class Siswa
class Siswa
{
    public function __construct(
        private string $nis,
        private string $nama
    ) {
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

// 2. Class Kelas
class Kelas
{
    /** @var Siswa[] */
    private array $daftarSiswa = [];

    public function __construct(private string $nama)
    {
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    public function daftarNama(): array
    {
        $namaSiswa = [];

        foreach ($this->daftarSiswa as $siswa) {
            $namaSiswa[] = $siswa->getNama();
        }

        return $namaSiswa;
    }
}

// 3. Membuat objek siswa
$siswa1 = new Siswa("001", "rahman");
$siswa2 = new Siswa("002", "kamispul");
$siswa3 = new Siswa("003", "ahmad");

// 4. Membuat objek kelas
$kelas = new Kelas("X-RPL");

// 5. Menambahkan siswa ke kelas
$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);
$kelas->tambahSiswa($siswa3);

// 6. Menampilkan data
echo "=== DATA KELAS ===\n";
echo "Jumlah Siswa: " . $kelas->jumlahSiswa() . "\n";

echo "\nDaftar Nama Siswa:\n";

foreach ($kelas->daftarNama() as $nama) {
    echo "- " . $nama . "\n";
}
?>
