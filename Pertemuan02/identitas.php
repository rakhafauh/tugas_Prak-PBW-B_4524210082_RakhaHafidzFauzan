<?php
interface Identitas
{
    public function ringkasan(): string;
}

class Mahasiswa implements Identitas
{
    private string $nim;
    private string $nama;
    private string $prodi;
    private int $semester;
    protected float $ipk;

    public function __construct(
        string $nim,
        string $nama,
        float $ipk,
        string $prodi = 'Teknik Informatika',
        int $semester = 1
    ) {
        $this->setNim($nim);
        $this->setNama($nama);
        $this->setProdi($prodi);
        $this->setSemester($semester);
        $this->setIpk($ipk);
    }

    public function setNim(string $nim): void
    {
        $nim = trim($nim);
        if ($nim === '') {
            throw new InvalidArgumentException('NIM tidak boleh kosong.');
        }
        $this->nim = $nim;
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);
        if ($nama === '') {
            throw new InvalidArgumentException('Nama tidak boleh kosong.');
        }
        $this->nama = $nama;
    }

    public function setProdi(string $prodi): void
    {
        $this->prodi = trim($prodi) !== '' ? trim($prodi) : 'Umum';
    }

    public function setSemester(int $semester): void
    {
        if ($semester < 1 || $semester > 14) {
            throw new InvalidArgumentException('Semester harus berada antara 1 sampai 14.');
        }
        $this->semester = $semester;
    }

    public function setIpk(float $ipk): void
    {
        if ($ipk < 0 || $ipk > 4) {
            throw new InvalidArgumentException('IPK harus 0 sampai 4.');
        }
        $this->ipk = $ipk;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getProdi(): string
    {
        return $this->prodi;
    }

    public function getSemester(): int
    {
        return $this->semester;
    }

    public function getIpk(): float
    {
        return $this->ipk;
    }

    public function predikatIpk(): string
    {
        if ($this->ipk >= 3.50) {
            return 'Sangat Memuaskan';
        }
        if ($this->ipk >= 3.00) {
            return 'Memuaskan';
        }
        return 'Perlu Peningkatan';
    }

    public function ringkasan(): string
    {
        return sprintf(
            '%s - %s (%s, Semester %d) - IPK: %.2f [%s]',
            $this->nim,
            $this->nama,
            $this->prodi,
            $this->semester,
            $this->ipk,
            $this->predikatIpk()
        );
    }
}

class MahasiswaBeasiswa extends Mahasiswa
{
    public function __construct(
        string $nim,
        string $nama,
        float $ipk,
        string $prodi,
        int $semester,
        private string $namaBeasiswa
    ) {
        parent::__construct($nim, $nama, $ipk, $prodi, $semester);
    }

    public function getNamaBeasiswa(): string
    {
        return $this->namaBeasiswa;
    }

    public function ringkasan(): string
    {
        return parent::ringkasan() . ' | Beasiswa: ' . $this->namaBeasiswa;
    }
}

$daftarMahasiswa = [];
$catatanError = [];

$dataUji = [
    ['4524210082', 'Rakha Hafidz Fauzan', 3.85, 'Teknik Informatika', 5, 'Beasiswa Prestasi Akademik'],
    ['2026001', 'Andi Pratama', 3.75, 'Teknik Informatika', 3, null],
    ['2026002', 'Siti Rahma', 3.40, 'Sistem Informasi', 3, null],
    ['2026999', 'Budi Uji Validasi', 4.65, 'Teknik Informatika', 2, null],
];

foreach ($dataUji as $row) {
    try {
        if ($row[5] !== null) {
            $daftarMahasiswa[] = new MahasiswaBeasiswa($row[0], $row[1], $row[2], $row[3], $row[4], $row[5]);
        } else {
            $daftarMahasiswa[] = new Mahasiswa($row[0], $row[1], $row[2], $row[3], $row[4]);
        }
    } catch (InvalidArgumentException $e) {
        $catatanError[] = $row[0] . ' (' . $row[1] . '): ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OOP Identitas Mahasiswa - Tugas 2 PBW</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 32px 16px; }
        .container { max-width: 960px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; font-size: 1.45rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; font-size: 0.92rem; }
        th { background: #1e293b; color: #ffffff; }
        tr:nth-child(even) { background: #f8fafc; }
        .error-box { margin-top: 18px; background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; }
        .ringkasan-list { margin-top: 18px; padding: 14px 18px; background: #eff6ff; border-radius: 8px; }
        .ringkasan-list ul { margin: 8px 0 0; padding-left: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Identitas Mahasiswa (OOP PHP)</h1>
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Semester</th>
                    <th>IPK</th>
                    <th>Predikat</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarMahasiswa as $mhs): ?>
                    <tr>
                        <td><?= htmlspecialchars($mhs->getNim(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($mhs->getNama(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($mhs->getProdi(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $mhs->getSemester(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(number_format($mhs->getIpk(), 2), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($mhs->predikatIpk(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $mhs instanceof MahasiswaBeasiswa ? 'Penerima ' . htmlspecialchars($mhs->getNamaBeasiswa(), ENT_QUOTES, 'UTF-8') : 'Reguler' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="ringkasan-list">
            <strong>Output Method <code>ringkasan()</code> (Polimorfisme Interface):</strong>
            <ul>
                <?php foreach ($daftarMahasiswa as $mhs): ?>
                    <li><?= htmlspecialchars($mhs->ringkasan(), ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php if (!empty($catatanError)): ?>
            <div class="error-box">
                <strong>Validasi Exception Tertangkap:</strong>
                <ul>
                    <?php foreach ($catatanError as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
