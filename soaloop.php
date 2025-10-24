<?php

// soal nomor 1
class hewan
{
    public $nama;
    public $jenis;
}
$hewan = new hewan();
$hewan->nama = 'Kucing<br>';
$hewan->jenis = 'mamalia';
echo $hewan->nama;
echo $hewan->jenis;
echo "<br>";


// soal nomor 2

class lingkaran
{
    public $jari;
    public $luas;

    function __construct($j, $l)
    {
        $this->jari = $j;
        $this->luas = $l;
    }

    function hasil()
    {
        $hasil = $this->jari * $this->luas;
        return $hasil;
    }
}

$objekPerkalian = new lingkaran(5, 7);

$hasilPerkalian = $objekPerkalian->hasil();

echo "jari jari nya adalah<br>" . $objekPerkalian->jari;
echo "luasnya nya adalah" . $objekPerkalian->luas;
echo "Hasil Perkalian adalah" . $hasilPerkalian;
echo "<br>";
echo "<br>";
echo "<br>";


// soal nomor 3


class Mahasiswa
{
    public $nama;
    private $nim;
    public $semester;
    private $no_hp;

    public function __construct($nama, $nim, $semester, $no_hp)
    {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->semester = $semester;
        $this->no_hp = $no_hp;
    }

    public function tampilkanData()
    {
        echo "nama:" . $this->nama;
        echo "<br>";
        echo "nim:" . $this->nim;
        echo "<br>";
        echo "semester:" . $this->semester;
        echo "<br>";
        echo "no_hp" . $this->no_hp;
        echo "<br>";
    }
}

$dataMahasiswa = [
    ["nama" => "Muhammad noval Saputra", "nim" => "12345678", "semester" => 7, "no_hp" => "08524752147"],
    ["nama" => "Agus", "nim" => "00000", "semester" => 2, "no_hp" => "011111"]
];

foreach ($dataMahasiswa as $key => $mhs) {
    $objekMahasiswa = new Mahasiswa($mhs["nama"], $mhs["nim"], $mhs["semester"], $mhs["no_hp"]);
    $objekMahasiswa->tampilkanData();
}

// soal nomor 4

// Class MataKuliah
class MataKuliah
{
    public $nama;
}

// Class Dosen
class Dosen
{
    public $nama;
    public $alamat;
    public $matkul; // object dari class MataKuliah
}

// Membuat objek MataKuliah
$matkul1 = new MataKuliah();
$matkul1->nama = "Pemrograman Web";

// Membuat objek Dosen
$dosen1 = new Dosen();
$dosen1->nama = "Muhammad Noval";
$dosen1->alamat = "Jakarta";
$dosen1->matkul = $matkul1; // Hubungkan dosen dengan mata kuliah
echo "<br>";
// Tampilkan data
echo "Nama Dosen: " . $dosen1->nama . "<br>";
echo "Mata Kuliah yang diajar: " . $dosen1->matkul->nama . "<br>";

echo "<br>";
// soal nomor 5

// Class induk
class Pegawai
{
    public $nama;

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    public function tampilkanData()
    {
        echo "Nama Pegawai: " . $this->nama . "<br>";
    }
}

// Class turunan dari Pegawai
class Manajer extends Pegawai
{
    public $departemen;

    public function __construct($nama, $departemen)
    {
        // Memanggil constructor dari class induk
        parent::__construct($nama);
        $this->departemen = $departemen;
    }

    // Method untuk menampilkan data manajer
    public function tampilkanData()
    {
        echo "Nama Manajer: " . $this->nama . "<br>";
        echo "Departemen: " . $this->departemen . "<br>";
    }
}

// Membuat objek dari class Pegawai
$pegawai1 = new Pegawai("Muhammad Noval");
$pegawai1->tampilkanData();

echo "<br>";

// Membuat objek dari class Manajer
$manajer1 = new Manajer("Aisyah Putri", "Teknologi Informasi");
$manajer1->tampilkanData();


echo "<br>";
// soal nomor 6


// Class induk Produk
class Produk
{
    public $nama;
    protected $harga;
    private $stock;

    // Constructor untuk mengisi data
    public function __construct($nama, $harga, $stock)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stock = $stock;
    }

    // Method untuk menampilkan data dari dalam class
    public function tampilkanProduk()
    {
        echo "Nama Produk: " . $this->nama . "<br>";
        echo "Harga: " . $this->harga . "<br>";
        echo "Stock: " . $this->stock . "<br><br>";
    }
}

// Class turunan dari Produk
class Elektronik extends Produk
{
    public function tampilkanElektronik()
    {
        // Bisa akses public dan protected, tapi tidak bisa akses private
        echo "Nama Elektronik: " . $this->nama . "<br>";
        echo "Harga Elektronik: " . $this->harga . "<br>";
        // echo $this->stock; // ❌ Tidak bisa diakses (private)
        echo "(Property 'stock' tidak bisa diakses karena bersifat private)<br><br>";
    }
}

// Membuat objek dari class Produk
$produk1 = new Produk("Laptop", 15000000, 10);
$produk1->tampilkanProduk();

// Membuat objek dari class Elektronik
$elektronik1 = new Elektronik("Televisi", 5000000, 5);
$elektronik1->tampilkanElektronik();


// SOAL NOMOR 7


// Class Laptop
class Laptop
{
    // Properti private hanya bisa diakses lewat setter & getter
    private $merk;

    // Setter → untuk mengatur nilai properti private
    public function setMerk($merk)
    {
        $this->merk = $merk;
    }

    // Getter → untuk mengambil nilai properti private
    public function getMerk()
    {
        return $this->merk;
    }
}

// Membuat objek dari class Laptop
$laptop1 = new Laptop();

// Mengatur nilai properti menggunakan setter
$laptop1->setMerk("ASUS ROG");

// Menampilkan nilai properti menggunakan getter
echo "Merk Laptop: " . $laptop1->getMerk();

// SOAL NOMOR 8

// Membuat class Utilitas
class Utilitas
{
    // Method static dapat dipanggil tanpa membuat objek
    public static function halo()
    {
        echo "Halo, Dunia!";
    }
}

echo "<br>";

// Memanggil method static tanpa membuat objek
Utilitas::halo();
