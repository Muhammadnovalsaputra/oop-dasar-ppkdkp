<?php
class Mahasiswa_1
{
    public $nama;
    public $umur;


    public function __construct($name, $usia)
    {
        $this->nama = $name;
        $this->umur = $usia;
    }
    public function getNama()
    {
        return $this->nama;
    }

    public function getUmur()
    {
        return $this->umur;
    }
    //     return $this->nama;
    // }

    // umur

}

$mhs1 = new Mahasiswa_1('noval<br>', 23);
echo $mhs1->getNama();
echo $mhs1->getUmur();
