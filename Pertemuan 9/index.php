<?php
// LAB 9 — Exception Handling

// 1. Custom Exception untuk nilai siswa
class NilaiTidakValidException extends Exception
{
}

// 2. Custom Exception untuk saldo rekening
class SaldoTidakCukupException extends Exception
{
}

// 3. Class Siswa
class Siswa
{
    private int $nilai = 0;

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException(
                "Nilai harus berada di antara 0 sampai 100."
            );
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

// 4. Class Rekening
class Rekening
{
    public function __construct(private float $saldo)
    {
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException(
                "Jumlah penarikan harus lebih dari 0."
            );
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo Rp{$this->saldo} tidak cukup untuk penarikan Rp{$jumlah}."
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

// 5. Percobaan Exception Siswa
try {
    $siswa = new Siswa();
    $siswa->setNilai(150);

    echo "Nilai siswa: " . $siswa->getNilai() . "\n";

} catch (NilaiTidakValidException $e) {
    echo "Tertangkap: " . $e->getMessage() . "\n";
}

// 6. Percobaan Exception Rekening
try {
    $rekening = new Rekening(100000);
    $rekening->tarik(150000);

    echo "Sisa saldo: Rp" . $rekening->getSaldo() . "\n";

} catch (SaldoTidakCukupException $e) {
    echo "Tertangkap: " . $e->getMessage() . "\n";
}
