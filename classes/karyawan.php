<?php
class Karyawan
{
    // Property private = encapsulation (tidak bisa diakses langsung dari luar class)
    private string $nama;
    private string $jabatan;
    private int $hariHadir;
    private int $jamLembur;

    public function __construct(string $nama, string $jabatan, int $hariHadir, int $jamLembur)
    {
        $this->nama      = $nama;
        $this->jabatan   = $jabatan;
        $this->hariHadir = $hariHadir;
        $this->jamLembur = $jamLembur;
    }

    // Getter: cara resmi membaca property private
    public function getNama(): string    { return $this->nama; }
    public function getJabatan(): string { return $this->jabatan; }
    public function getHariHadir(): int  { return $this->hariHadir; }
    public function getJamLembur(): int  { return $this->jamLembur; }

    // switch-case: gaji pokok ditentukan oleh jabatan
    public function getGajiPokok(): int
    {
        switch ($this->jabatan) {
            case 'Manajer':    return 8000000;
            case 'Supervisor': return 6000000;
            case 'Staff':      return 4500000;
            case 'Magang':     return 2000000;
            default:           return 0;
        }
    }

    public function hitungUangMakan(): int
    {
        return $this->hariHadir * 25000;
    }

    public function hitungLembur(): int
    {
        return $this->jamLembur * 30000;
    }

    // if: bonus berdasarkan kehadiran
    public function hitungBonus(): int
    {
        if ($this->hariHadir >= 24) {
            return 500000;
        } elseif ($this->hariHadir >= 20) {
            return 250000;
        }
        return 0;
    }

    public function hitungGajiKotor(): int
    {
        return $this->getGajiPokok() + $this->hitungUangMakan()
             + $this->hitungLembur() + $this->hitungBonus();
    }

    // Potongan 5% jika gaji kotor di atas 6 juta (aturan contoh, bukan aturan pajak asli)
    public function hitungPotongan(): int
    {
        if ($this->hitungGajiKotor() > 6000000) {
            return (int) round($this->hitungGajiKotor() * 0.05);
        }
        return 0;
    }

    public function hitungGajiBersih(): int
    {
        return $this->hitungGajiKotor() - $this->hitungPotongan();
    }
}