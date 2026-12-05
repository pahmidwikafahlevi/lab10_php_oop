<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><hr>";
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }
}

$mhs1 = new Mahasiswa("312510169", "Lingga Chezya Poetra", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510178", "Dio Surya Pratama", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510003", "Faza Fauzan Adhima", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah Perubahan Program Studi pada Mahasiswa 2</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>
