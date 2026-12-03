<?php
declare(strict_types=1);

// LAB 4 — Static, Const, Fitur PHP 8

// =====================================
// CLASS MAHASISWA
// =====================================

class Mahasiswa
{
    // Konstanta class
    public const BATAS_SKS = 24;

    // Static property untuk menghitung object
    private static int $jumlah = 0;

    // Constructor Promotion
    public function __construct(
        public readonly string $nim,
        public string $nama
    ) {
        self::$jumlah++;
    }

    // Static method
    public static function getJumlah(): int
    {
        return self::$jumlah;
    }
}


// =====================================
// ENUM SEMESTER
// =====================================

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}


// =====================================
// ENUM PREDIKAT
// =====================================

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }
}


// =====================================
// MEMBUAT OBJECT MAHASISWA
// =====================================

$mhs1 = new Mahasiswa(
    '24.24.029897',
    'Muhammad Kamispul Rahman'
);

$mhs2 = new Mahasiswa(
    '24.24.029898',
    'Andi Saputra'
);

$mhs3 = new Mahasiswa(
    '24.24.029899',
    'Budi Santoso'
);


// =====================================
// MENAMPILKAN DATA MAHASISWA
// =====================================

echo "===== DATA MAHASISWA =====\n\n";

$daftarMahasiswa = [$mhs1, $mhs2, $mhs3];

foreach ($daftarMahasiswa as $mhs) {
    echo "NIM   : {$mhs->nim}\n";
    echo "Nama  : {$mhs->nama}\n";
    echo "--------------------------\n";
}


// =====================================
// STATIC DAN CONST
// =====================================

echo "\n===== STATIC DAN CONST =====\n";

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";

echo "Jumlah Object Mahasiswa: "
    . Mahasiswa::getJumlah() . "\n";


// =====================================
// ENUM SEMESTER
// =====================================

echo "\n===== ENUM SEMESTER =====\n";

$semester = Semester::Ganjil;

echo "Semester: " . $semester->value . "\n";


// =====================================
// ENUM PREDIKAT
// =====================================

echo "\n===== ENUM PREDIKAT =====\n";

$predikat = Predikat::Cumlaude;

echo "Predikat: " . $predikat->label() . "\n";


// =====================================
// CONTOH READONLY
// =====================================

// NIM boleh dibaca
echo "\nNIM Mahasiswa: " . $mhs1->nim . "\n";

// Nama boleh diubah
$mhs1->nama = 'Muhammad Kamispul Rahman';

// Contoh akses ilegal (jangan dijalankan):
// $mhs1->nim = '999999'; 
// Error karena properti nim bersifat readonly.

?>
