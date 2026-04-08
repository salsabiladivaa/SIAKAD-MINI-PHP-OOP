<?php
// Tangkap data dari form index.php
$nama = $_POST['nama'] ?? '';
$nim = $_POST['nim'] ?? '';
$prodi = $_POST['prodi'] ?? ''; // Tambahan data Prodi
$dosen = $_POST['dosen'] ?? '';
$mk = $_POST['mk'] ?? [];
$sks = $_POST['sks'] ?? [];
$nilai = $_POST['nilai'] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil KHS - <?php echo $nama; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="khs-card">
        
        <div class="header-kampus">
            <img src="logo.png" class="logo">
            <div class="header-text">
                <h4>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h4>
                <p>Politeknik Negeri Jember</p>
                <p>Jl. Mastrip No. 164 Jember</p>
            </div>
        </div>

        <hr border="1">

        <div class="judul">
            <h3>KARTU HASIL STUDI</h3>
            <p>SEMESTER GENAP 2025/2026</p>
        </div>

        <div class="khs-info">
            <div>Nama</div> <div>:</div> <div><?php echo $nama; ?></div>
            <div>NIM</div> <div>:</div> <div><?php echo $nim; ?></div>
            <div>Program Studi</div> <div>:</div> <div><?php echo $prodi; ?></div> <div>Dosen Wali</div> <div>:</div> <div><?php echo $dosen; ?></div>
        </div>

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
                <?php 
                $total_sks = 0;
                $total_bobot = 0;

                for ($i = 0; $i < count($mk); $i++) {
                    $n = $nilai[$i];
                    if($n >= 80) { $grade = "A"; $bobot = 4; }
                    elseif($n >= 70) { $grade = "B"; $bobot = 3; }
                    elseif($n >= 60) { $grade = "C"; $bobot = 2; }
                    else { $grade = "D"; $bobot = 1; }

                    $total_sks += $sks[$i];
                    $total_bobot += ($bobot * $sks[$i]);
                ?>
                <tr>
                    <td class="center"><?php echo $i+1; ?></td>
                    <td><?php echo $mk[$i]; ?></td>
                    <td class="center"><?php echo $sks[$i]; ?></td>
                    <td class="center"><?php echo $nilai[$i]; ?></td>
                    <td class="center"><?php echo $grade; ?></td>
                    <td class="center"><?php echo $bobot; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="summary">
            <p>Total SKS: <?php echo $total_sks; ?></p>
            <p>IPK: <?php echo ($total_sks > 0) ? number_format($total_bobot / $total_sks, 2) : '0.00'; ?></p>
        </div>

        <div class="ttd-container">
            <div class="ttd-box">
                <p>Dosen Wali,</p>
                <p><?php echo $prodi; ?></p> <br><br><br>
                <p>......................................................</p>
                <p><strong>( <?php echo $dosen; ?> )</strong></p>
            </div>

            <div class="ttd-box">
                <p>Jember, <?php echo date('d F Y'); ?></p>
                <p>Mahasiswa,</p>
                <br><br><br><br> 
                <p>......................................................</p>
                <p><strong>( <?php echo $nama; ?> )</strong></p>
            </div>
        </div>

        <div class="action-buttons no-print">
            <button type="button" onclick="window.history.back()" class="btn-back">Kembali</button>
            <button type="button" onclick="window.print()" class="btn-print">Cetak KHS</button>
        </div>

    </div>
</div>

</body>
</html>