<?php
class Mahasiswa
{
    public $nama;
    public $umur;


    public function setNama($name)
    {
        $this->nama = $name;
    }
    public function getNama()
    {
        return $this->nama;
    }

    // umur

    public function setUmur($usia)
    {
        $this->umur = $usia;
    }
    public function getUmur()
    {
        return $this->umur;
    }
}

$mhs1 = new Mahasiswa();
$mhs1->setNama('Noval');
echo $mhs1->getNama();
$mhs1->setUmur(40);
echo $mhs1->getUmur();
