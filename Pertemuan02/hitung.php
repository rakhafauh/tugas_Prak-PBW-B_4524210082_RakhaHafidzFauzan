<?php
interface BisaDihitung
{
    public function hargaAkhir(): float;
    public function hargaNormal(): float;
}

class Produk implements BisaDihitung
{
    public function __construct(
        protected string $nama,
        protected float $harga,
        protected int $jumlah = 1
    ) {
        if ($harga < 0) {
            throw new InvalidArgumentException('Harga produk tidak boleh negatif.');
        }
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah produk minimal 1.');
        }
    }

    public function hargaNormal(): float
    {
        return $this->harga * $this->jumlah;
    }

    public function hargaAkhir(): float
    {
        return $this->hargaNormal();
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getJumlah(): int
    {
        return $this->jumlah;
    }

    public function keterangan(): string
    {
        return 'Harga Normal';
    }
}

class ProdukDiskon extends Produk
{
    public function __construct(
        string $nama,
        float $harga,
        private float $diskon,
        int $jumlah = 1
    ) {
        if ($diskon < 0 || $diskon > 100) {
            throw new InvalidArgumentException('Persentase diskon harus antara 0 sampai 100.');
        }
        parent::__construct($nama, $harga, $jumlah);
    }

    public function hargaAkhir(): float
    {
        return $this->hargaNormal() * (1 - $this->diskon / 100);
    }

    public function keterangan(): string
    {
        return 'Diskon ' . $this->diskon . '%';
    }
}

class ProdukBundling extends Produk
{
    public function __construct(
        string $nama,
        float $harga,
        int $jumlah,
        private float $diskonPaket,
        private float $ppn = 11.0
    ) {
        if ($diskonPaket < 0 || $diskonPaket > 100) {
            throw new InvalidArgumentException('Diskon paket harus antara 0 sampai 100.');
        }
        parent::__construct($nama, $harga, $jumlah);
    }

    public function hargaAkhir(): float
    {
        $setelahDiskon = $this->hargaNormal() * (1 - $this->diskonPaket / 100);
        return $setelahDiskon * (1 + $this->ppn / 100);
    }

    public function keterangan(): string
    {
        return sprintf('Bundling Diskon %.0f%% + PPN %.0f%%', $this->diskonPaket, $this->ppn);
    }
}

class KeranjangBelanja
{
    /** @var Produk[] */
    private array $items = [];

    public function tambah(Produk $produk): void
    {
        $this->items[] = $produk;
    }

    /** @return Produk[] */
    public function semuaItem(): array
    {
        return $this->items;
    }

    public function totalNormal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->hargaNormal();
        }
        return $total;
    }

    public function totalBayar(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->hargaAkhir();
        }
        return $total;
    }

    public function totalSelisih(): float
    {
        return $this->totalNormal() - $this->totalBayar();
    }
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

$keranjang = new KeranjangBelanja();
$pesanValidasi = [];

try {
    $keranjang->tambah(new Produk('Keyboard Mekanikal', 250000, 1));
    $keranjang->tambah(new ProdukDiskon('Mouse Wireless', 150000, 10, 2));
    $keranjang->tambah(new ProdukBundling('Paket Headset + Stand', 320000, 2, 15, 11));
} catch (InvalidArgumentException $e) {
    $pesanValidasi[] = $e->getMessage();
}

// Uji validasi diskon di luar batas (0-100%)
try {
    $keranjang->tambah(new ProdukDiskon('Flashdisk Promo Salah', 80000, 150));
} catch (InvalidArgumentException $e) {
    $pesanValidasi[] = 'Produk gagal dimasukkan: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Harga Produk OOP - Tugas 2 PBW</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 32px 16px; }
        .container { max-width: 860px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; font-size: 1.45rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; font-size: 0.93rem; }
        th { background: #0f172a; color: #ffffff; }
        .right { text-align: right; }
        .summary { margin-top: 18px; display: flex; justify-content: flex-end; }
        .summary-box { width: 320px; background: #f1f5f9; border-radius: 8px; padding: 14px 16px; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.95rem; }
        .summary-row.total { border-top: 1px solid #cbd5e1; padding-top: 8px; font-weight: 700; font-size: 1.05rem; color: #1d4ed8; }
        .warn-box { margin-top: 16px; background: #fef3c7; color: #92400e; padding: 12px 16px; border-radius: 8px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Struk Perhitungan Harga Produk (OOP PHP)</h1>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Skema</th>
                    <th class="right">Harga Normal</th>
                    <th class="right">Harga Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($keranjang->semuaItem() as $produk): ?>
                    <tr>
                        <td><?= htmlspecialchars($produk->getNama(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $produk->getJumlah(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($produk->keterangan(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="right"><?= htmlspecialchars(formatRupiah($produk->hargaNormal()), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="right"><strong><?= htmlspecialchars(formatRupiah($produk->hargaAkhir()), ENT_QUOTES, 'UTF-8') ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Total Harga Normal</span>
                    <span><?= htmlspecialchars(formatRupiah($keranjang->totalNormal()), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="summary-row">
                    <span>Selisih Diskon/Pajak</span>
                    <span><?= htmlspecialchars(formatRupiah($keranjang->totalSelisih()), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total Bayar</span>
                    <span><?= htmlspecialchars(formatRupiah($keranjang->totalBayar()), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
        </div>

        <?php if (!empty($pesanValidasi)): ?>
            <div class="warn-box">
                <strong>Catatan Validasi OOP:</strong>
                <ul>
                    <?php foreach ($pesanValidasi as $msg): ?>
                        <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
