<?php
require_once 'CetakLaporan.php';

class KHS implements CetakLaporan {
    private $mahasiswa;
    private $dosen;
    private $listNilai = [];

    public function __construct($mahasiswa, $dosen) {
        $this->mahasiswa = $mahasiswa;
        $this->dosen = $dosen;
    }

    public function tambahNilai($nilai) {
        $this->listNilai[] = $nilai;
    }

    public function hitungIPK() {
        $total = 0;
        $totalSks = 0;

        foreach ($this->listNilai as $n) {
            $total += $n->getBobot() * $n->getMatkul()->sks;
            $totalSks += $n->getMatkul()->sks;
        }

        return $totalSks > 0 ? $total / $totalSks : 0;
    }

    public function cetak() {
        $no = 1;
        $totalSks = 0;
?>

<div class="khs-card">

    <!-- HEADER -->
    <div class="header-kampus">
        <img src="logo.png" class="logo">
        <div class="header-text">
            <h4>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h4>
            <p>Politeknik Negeri Jember</p>
            <p>Jl. Mastrip No.164 Jember</p>
        </div>
    </div>

    <hr>

    <!-- JUDUL -->
    <div class="judul">
        <h3>KARTU HASIL STUDI</h3>
        <p>SEMESTER GENAP 2025/2026</p>
    </div>

    <!-- INFO -->
    <div class="khs-info">
        <div>Nama</div><div>:</div><div><?= $this->mahasiswa->getNama(); ?></div>
        <div>NIM</div><div>:</div><div><?= $this->mahasiswa->getNim(); ?></div>
        <div>Dosen Wali</div><div>:</div><div><?= $this->dosen->getNama(); ?></div>
    </div>

    <!-- TABEL -->
    <table class="khs-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Nilai</th>
                <th>Grade</th>
                <th>Bobot</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($this->listNilai as $n): 
            $sks = $n->getMatkul()->sks;
            $totalSks += $sks;
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $n->getMatkul()->nama; ?></td>
                <td class="center"><?= $sks; ?></td>
                <td class="center"><?= $n->getNilai(); ?></td>
                <td class="center"><?= $n->getGrade(); ?></td>
                <td class="center"><?= $n->getBobot(); ?></td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

    <!-- SUMMARY -->
    <div class="summary">
        <p>Total SKS: <?= $totalSks; ?></p>
        <p>IPK: <?= number_format($this->hitungIPK(), 2); ?></p>
    </div>

    <!-- TTD -->
    <div class="ttd">
        <div>
            <p>Dosen Wali</p>
            <br><br>
            <p><?= $this->dosen->getNama(); ?></p>
        </div>
        <div>
            <p>Mahasiswa</p>
            <br><br>
            <p><?= $this->mahasiswa->getNama(); ?></p>
        </div>
    </div>

</div>

<?php
    }
}