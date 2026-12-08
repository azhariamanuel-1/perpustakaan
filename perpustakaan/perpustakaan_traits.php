
<?php
// TRAIT MENCATAT AKTIVITAS
trait MencatatAktivitas {
    private array $riwayatAktivitas = [];

    public function catatAktivitas(string $aktivitas): void {
        $this->riwayatAktivitas[] = [
            "aktivitas" => $aktivitas,
            "waktu" => date("d-m-Y H:i:s")
        ];
    }

    public function tampilkanRiwayatAktivitas(): array {
        return $this->riwayatAktivitas;
    }
}

// INTERFACE PEMINJAMAN
interface DapatDipinjam {
    public function pinjam(): void;
    public function kembalikan(): void;
    public function getStatusPeminjaman(): string;
}

// ABSTRACT CLASS
abstract class KoleksiPerpustakaan {
    protected string $judul;
    protected string $penulis;

    public function __construct(string $judul, string $penulis) {
        $this->judul = $judul;
        $this->penulis = $penulis;
    }

    abstract public function tampilkanInformasi(): void;
}

// CLASS BUKU
class Buku extends KoleksiPerpustakaan implements DapatDipinjam {
    use MencatatAktivitas;
    private bool $sedangDipinjam = false;

    public function tampilkanInformasi(): void {
        echo "Judul: {$this->judul}<br>Penulis: {$this->penulis}<br>";
        $this->catatAktivitas("Informasi buku ditampilkan");
    }

    public function pinjam(): void {
        if ($this->sedangDipinjam) {
            throw new LogicException("Buku sedang dipinjam.");
        }
        $this->sedangDipinjam = true;
        $this->catatAktivitas("Buku dipinjam");
    }

    public function kembalikan(): void {
        $this->sedangDipinjam = false;
        $this->catatAktivitas("Buku dikembalikan");
    }

    public function getStatusPeminjaman(): string {
        return $this->sedangDipinjam ? "Dipinjam" : "Tersedia";
    }
}

// CLASS MAJALAH
class Majalah extends KoleksiPerpustakaan {
    use MencatatAktivitas;

    public function tampilkanInformasi(): void {
        echo "Judul: {$this->judul}<br>Penulis: {$this->penulis}<br>";
        $this->catatAktivitas("Informasi majalah ditampilkan");
    }
}

// MEMBUAT OBJEK DAN PENGUJIAN
$buku = new Buku("Pemrograman PHP", "Andi Pratama");
$majalah = new Majalah("Teknologi Masa Kini", "Budi Santoso");

ob_start();
$buku->tampilkanInformasi();
$infoBuku = ob_get_clean();

ob_start();
$majalah->tampilkanInformasi();
$infoMajalah = ob_get_clean();

$statusAwal = $buku->getStatusPeminjaman();
$buku->pinjam();
$statusPinjam = $buku->getStatusPeminjaman();
$buku->kembalikan();
$statusKembali = $buku->getStatusPeminjaman();

function tampilkanRiwayat(array $data): void {
    echo "<table><tr><th>No</th><th>Aktivitas</th><th>Waktu</th></tr>";
    foreach ($data as $i => $item) {
        echo "<tr><td>".($i+1)."</td><td>{$item['aktivitas']}</td>";
        echo "<td>{$item['waktu']}</td></tr>";
    }
    echo "</table>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sistem Perpustakaan</title>
<style>
body { font-family:Arial; background:#eee; margin:30px; }
.container { max-width:700px; margin:auto; background:white; padding:25px; }
h2 { border-bottom:1px solid #ccc; padding-bottom:8px; }
.section { margin-bottom:25px; line-height:1.8; }
table { width:100%; border-collapse:collapse; }
th,td { border:1px solid #ccc; padding:9px; text-align:left; }
th { background:#eee; }
</style>
</head>
<body>
<div class="container">

<h1>Sistem Informasi Buku Perpustakaan</h1>
<p>Praktikum Pemrograman Berorientasi Objek</p>

<div class="section">
<h2>1. Informasi Buku</h2>
<?= $infoBuku ?>
</div>

<div class="section">
<h2>2. Informasi Majalah</h2>
<?= $infoMajalah ?>
</div>

<div class="section">
<h2>3. Status Peminjaman</h2>
Status Awal: <?= $statusAwal ?><br>
Setelah Dipinjam: <?= $statusPinjam ?><br>
Setelah Dikembalikan: <?= $statusKembali ?>
</div>

<div class="section">
<h2>4. Riwayat Aktivitas Buku</h2>
<?php tampilkanRiwayat($buku->tampilkanRiwayatAktivitas()); ?>
</div>

<div class="section">
<h2>5. Riwayat Aktivitas Majalah</h2>
<?php tampilkanRiwayat($majalah->tampilkanRiwayatAktivitas()); ?>
</div>

</div>
</body>
</html>
