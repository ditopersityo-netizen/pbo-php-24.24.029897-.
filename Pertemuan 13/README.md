# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

## 1. Tabel Analisis Pelanggaran SOLID & Code Smell

| Masalah / Code Smell | Prinsip yang Dilanggar | Perbaikan (Refactor) |
| :--- | :--- | :--- |
| Setiap jenis diskon baru memaksa kita mengubah isi method `Kasir::bayar()` dengan menambah blok `elseif`. | **OCP (Open/Closed Principle)** | Buat *interface* `Diskon` dan pindahkan logika tiap diskon ke class terpisah (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`). |
| Class `Kasir` bergantung pada tipe string mentah (`'pelajar'`, `'member'`) dan logika konkret, bukan abstraksi. | **DIP (Dependency Inversion Principle)** | Ubah parameter `Kasir::bayar(float $total, Diskon $d)` agar bergantung pada abstraksi *interface* `Diskon`. |
| Class `Kasir` memegang dua tanggung jawab: memproses pembayaran sekaligus menghitung semua rumus diskon. | **SRP (Single Responsibility Principle)** | Pisahkan tanggung jawab perhitungan diskon ke masing-masing class implementasi `Diskon`. |
| Penggunaan *magic strings* (`'pelajar'`, `'member'`) dan *magic numbers* (`0.9`, `5000`) langsung di dalam kode. | **Clean Code** | Gantikan *magic strings* dengan class bertipe jelas (`DiskonPelajar`, `DiskonMember`) agar aman dari salah ketik (*typo*). |
| Tidak ada validasi jika potongan `5000` membuat total menjadi negatif (misal total `3000` menjadi `-2000`). | **Defensive Programming / Clean Code** | Gunakan `max(0, $total - 5000)` di `DiskonMember::hitung()`. |

## 2. Kode Hasil Refactor (PHP)

```php
<?php

interface Diskon
{
    public function hitung(float $total): float;
}

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}

class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0, $total - 5000);
    }
}

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}

class Kasir
{
    public function bayar(float $total, Diskon$d): float
    {
        return $d->hitung($total);
    }
}

// Uji coba
$kasir = new Kasir();
echo "DiskonPelajar (100.000): " . $kasir->bayar(100000, new DiskonPelajar()) . "\n";
echo "DiskonMember (100.000): " . $kasir->bayar(100000, new DiskonMember()) . "\n";
echo "TanpaDiskon (100.000): " . $kasir->bayar(100000, new TanpaDiskon()) . "\n";
```
