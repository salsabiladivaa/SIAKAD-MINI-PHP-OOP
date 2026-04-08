<?php
class Nilai {
    private $matkul;
    private $nilai;

    public function __construct($matkul, $nilai) {
        $this->matkul = $matkul;
        $this->nilai = $nilai;
    }

    public function getBobot() {
        $nilai = $this->nilai;

        if ($nilai >= 85) return 4;       // A
        elseif ($nilai >= 75) return 3;   // B
        elseif ($nilai >= 65) return 2;   // C
        elseif ($nilai >= 50) return 1;   // D
        else return 0;                    // E
    }

    public function getGrade() {
        $nilai = $this->nilai;

        if ($nilai >= 85) return "A";
        elseif ($nilai >= 75) return "B";
        elseif ($nilai >= 65) return "C";
        elseif ($nilai >= 50) return "D";
        else return "E";
    }

    public function getMatkul() {
        return $this->matkul;
    }

    public function getNilai() {
        return $this->nilai;
    }
}