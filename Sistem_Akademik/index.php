<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD MINI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-wrapper">
    <div class="card">
        <div class="header-kampus">
            <img src="logo.png" class="logo">
            <div class="header-text">
                <h4>Politeknik Negeri Jember</h4>
                <p>Sistem Informasi Akademik</p>
            </div>
        </div>

        <div class="judul">
            <h3>Form Input KHS</h3>
        </div>

        <form method="POST" action="hasil.php">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" required>

            <label>NIM</label>
            <input type="text" name="nim" required>

            <label>Program Studi</label>
            <select name="prodi" id="prodi" onchange="updateFilter()" required>
                <option value="">Pilih Program Studi</option>
                <option value="Bisnis Digital">Bisnis Digital</option>
                <option value="Produksi Media">Produksi Media</option>
                <option value="Manajemen Agribisnis">Manajemen Agribisnis</option>
            </select>

            <label>Dosen Wali</label>
            <select name="dosen" id="dosen" required>
                <option value="">Pilih Prodi Terlebih Dahulu</option>
            </select>

            <h4>Mata Kuliah</h4>
            <div id="matkul-container">
                <div class="matkul-group">
                    <select name="mk[]" onchange="setSKS(this); cekDuplikat()" required>
                        <option value="">Pilih Prodi Terlebih Dahulu</option>
                    </select>
                    <input type="number" name="sks[]" readonly placeholder="SKS">
                    <input type="number" name="nilai[]" min="0" max="100" placeholder="Nilai" required>
                </div>
            </div>

            <button type="button" onclick="tambahMatkul()" class="btn-secondary">
                + Tambah Mata Kuliah
            </button>

            <button type="submit" class="btn-primary">
                Proses KHS
            </button>
        </form>
    </div>
</div>

<script>
// --- MASTER DATA ---
const dataMaster = {
    "Bisnis Digital": {
        dosen: ["Eka Yuniar, S.Kom., MMSI", "Mas’ud Hermansyah S.Kom, M.Kom", "Lukman Hakim S.Kom., M.Kom", "Rizky Aditya Nugroho S.A.B., M.M.", "Imam Abrori S.E., M.M."],
        matkul: [
            { nama: "Visualisasi Keputusan Bisnis", sks: 4 },
            { nama: "Manajemen Pemasaran Digital", sks: 2 },
            { nama: "Pemrograman Berorientasi Objek", sks: 3 }, // Tadi kurang koma di sini
            { nama: "Desain Grafis dan Multimedia", sks: 4 },
            { nama: "Intermediate English", sks: 3 },
            { nama: "Bahasa Indonesia", sks: 2 },
            { nama: "Kewarganegaraan", sks: 2 }
        ]
    },
    "Manajemen Agribisnis": {
        dosen: ["Linda Ekadewi Widyatami, S.P., M.P.", "Alwan Abdurrahman, S.H., M.M.", "Rizal Perlambang, S.E., M.P", "Retno Sari Mahanani, S.P., M.M."],
        matkul: [
            { nama: "Pancasila", sks: 2 },
            { nama: "Pengantar Ilmu Pertanian", sks: 2 },
            { nama: "Manajemen Produksi dan Operasi Agribisnis", sks: 4 }, // Tadi kurang koma di sini
            { nama: "Basic English", sks: 4 },
            { nama: "Dasar-Dasar Agronomi", sks: 4 },
            { nama: "Pengantar Ilmu Ekonomi", sks: 4 },
            { nama: "Dasar-Dasar Manajemen", sks: 4 }
        ]
    },
    "Produksi Media": {
        dosen: ["Nur Afni Rachman, S.I.Kom, M.Med.Kom", "Astrid Hidayanti Ananda Putri, S.I.Kom, M.Med.Kom", "Fuad Nasir, S.Sos, M.I.Kom", "Ahmad Mahrus Mubarok, S.Sn"],
        matkul: [
            { nama: "Kewarganegaraan", sks: 2 },
            { nama: "Basic English", sks: 3 },
            { nama: "Bahasa Indonesia", sks: 2 }
        ]
    }
};

// 1. FUNGSI FILTER OTOMATIS
function updateFilter() {
    const prodi = document.getElementById('prodi').value;
    const dosenSelect = document.getElementById('dosen');
    const mkSelects = document.querySelectorAll('select[name="mk[]"]');

    // Kosongkan Dosen & Mata Kuliah
    dosenSelect.innerHTML = '<option value="">Pilih Dosen</option>';
    mkSelects.forEach(s => s.innerHTML = '<option value="">Pilih Mata Kuliah</option>');

    if (dataMaster[prodi]) {
        // Isi Dosen
        dataMaster[prodi].dosen.forEach(d => {
            dosenSelect.innerHTML += `<option value="${d}">${d}</option>`;
        });

        // Isi Matkul untuk baris pertama
        mkSelects.forEach(s => {
            dataMaster[prodi].matkul.forEach(m => {
                s.innerHTML += `<option value="${m.nama}" data-sks="${m.sks}">${m.nama}</option>`;
            });
        });
    }
}

// 2. AUTO ISI SKS
function setSKS(select) {
    let sks = select.options[select.selectedIndex].getAttribute("data-sks");
    select.parentElement.querySelector('input[name="sks[]"]').value = sks || "";
}

// 3. TAMBAH BARIS MATKUL
function tambahMatkul() {
    const prodi = document.getElementById('prodi').value;
    if (!prodi) {
        alert("Pilih Program Studi terlebih dahulu!");
        return;
    }

    let container = document.getElementById("matkul-container");
    let div = document.createElement("div");
    div.classList.add("matkul-group");

    let mkOptions = dataMaster[prodi].matkul.map(m => 
        `<option value="${m.nama}" data-sks="${m.sks}">${m.nama}</option>`
    ).join('');

    div.innerHTML = `
        <select name="mk[]" onchange="setSKS(this); cekDuplikat()" required>
            <option value="">Pilih Mata Kuliah</option>
            ${mkOptions}
        </select>
        <input type="number" name="sks[]" readonly placeholder="SKS">
        <input type="number" name="nilai[]" min="0" max="100" placeholder="Nilai" required>
    `;
    container.appendChild(div);
}

// 4. CEK DUPLIKAT
function cekDuplikat() {
    let selects = document.querySelectorAll('select[name="mk[]"]');
    let values = [];
    for (let s of selects) {
        if (s.value !== "") {
            if (values.includes(s.value)) {
                alert("Mata kuliah tidak boleh sama!");
                s.value = "";
                s.parentElement.querySelector('input[name="sks[]"]').value = "";
            } else {
                values.push(s.value);
            }
        }
    }
}
</script>

</body>
</html>