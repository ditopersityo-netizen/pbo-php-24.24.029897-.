<?php
// LAB 7 — Trait Timestampable

trait Timestampable
{
    protected ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

class Buku
{
    use Timestampable;

    public function __construct(public string $judul)
    {
        $this->touch();
    }
}

class Anggota
{
    use Timestampable;

    public function __construct(public string $nama)
    {
        $this->touch();
    }
}

// Membuat objek Buku
$buku = new Buku("Laskar Pelangi");

// Membuat objek Anggota
$anggota = new Anggota("Dewi");

// Menampilkan hasil
echo "=== DATA BUKU ===\n";
echo "Judul: " . $buku->judul . "\n";
echo "Dibuat: " . $buku->getCreatedAt() . "\n\n";

echo "=== DATA ANGGOTA ===\n";
echo "Nama: " . $anggota->nama . "\n";
echo "Dibuat: " . $anggota->getCreatedAt() . "\n";
?>
