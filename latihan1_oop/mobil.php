
<?php

// Membuat class Mobil
class Mobil
{
    // Property
    public $merk;
    public $warna;
    public $tahun;

    // Constructor
    public function __construct($merk, $warna, $tahun)
    {
        $this->merk = $merk;
        $this->warna = $warna;
        $this->tahun = $tahun;
    }

    // Method untuk menampilkan informasi mobil
    public function tampilkanInfo()
    {
        echo "Merk Mobil: " . $this->merk . "<br>";
        echo "Warna: " . $this->warna . "<br>";
        echo "Tahun: " . $this->tahun . "<br>";
    }
}

// Membuat object
$mobil1 = new Mobil("Toyota", "Hitam", 2022);
$mobil2 = new Mobil("Honda", "Merah", 2023);

// Menampilkan informasi
echo "<h2>Data Mobil 1</h2>";
$mobil1->tampilkanInfo();

echo "<hr>";

echo "<h2>Data Mobil 2</h2>";
$mobil2->tampilkanInfo();

?>
