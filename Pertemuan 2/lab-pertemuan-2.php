
<?php

// LAB 2 — Class, Object, Constructor

// =====================================
// CLASS MAHASISWA
// =====================================

class Mahasiswa
{
    public string $nim;
    public string $nama;
    public string $prodi;
    public float $ipk;

    // Constructor
    public function __construct(
        string $nim,
        string $nama,
        string $prodi,
        float $ipk
    ) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    // Method info()
    public function info(): string
    {
        return "NIM: {$this->nim}\n"
            . "Nama: {$this->nama}\n"
            . "Prodi: {$this->prodi}\n"
            . "IPK: {$this->ipk}\n";
    }

    // Method predikat()
    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return "Cumlaude";
        } elseif ($this->ipk >= 3.01) {
            return "Sangat Memuaskan";
        } else {
            return "Memuaskan";
        }
    }
}


// =====================================
// CLASS PRODUK
// =====================================

class Produk
{
    public string $nama;
    public int $harga;
    public int $stok;

    // Constructor
    public function __construct(
        string $nama,
        int $harga,
        int $stok
    ) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // Method totalNilai()
    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}


// =====================================
// MEMBUAT 3 OBJECT MAHASISWA
// =====================================

$mahasiswa1 = new Mahasiswa(
    "24.24.029897",
    "Muhammad Kamispul Rahman",
    "Pendidikan Teknologi Informasi",
    3.75
);

$mahasiswa2 = new Mahasiswa(
    "24.24.029898",
    "Andi Saputra",
    "Pendidikan Teknologi Informasi",
    3.40
);

$mahasiswa3 = new Mahasiswa(
    "24.24.029899",
    "Budi Santoso",
    "Pendidikan Teknologi Informasi",
    2.90
);


// =====================================
// MENAMPILKAN DATA MAHASISWA
// =====================================

echo "===== DATA MAHASISWA =====\n\n";

$daftarMahasiswa = [
    $mahasiswa1,
    $mahasiswa2,
    $mahasiswa3
];

foreach ($daftarMahasiswa as $mahasiswa) {
    echo $mahasiswa->info();
    echo "Predikat: " . $mahasiswa->predikat();
    echo "\n--------------------------\n";
}


// =====================================
// MEMBUAT OBJECT PRODUK
// =====================================

$produk1 = new Produk("Laptop", 7500000, 5);
$produk2 = new Produk("Keyboard", 250000, 10);
$produk3 = new Produk("Mouse", 100000, 15);


// =====================================
// MENAMPILKAN NILAI PRODUK
// =====================================

echo "\n===== DATA PRODUK =====\n\n";

$daftarProduk = [
    $produk1,
    $produk2,
    $produk3
];

foreach ($daftarProduk as $produk) {
    echo "Nama Produk: {$produk->nama}\n";
    echo "Harga: Rp " . number_format($produk->harga, 0, ',', '.') . "\n";
    echo "Stok: {$produk->stok}\n";
    echo "Total Nilai: Rp "
        . number_format($produk->totalNilai(), 0, ',', '.') . "\n";
    echo "--------------------------\n";
}

?>
