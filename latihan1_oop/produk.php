
<?php

class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}

$produk = new Produk("P001", "Laptop", 8000000, 10);

echo "<h2>Data Produk</h2>";

$produk->tampilkanInfo();

echo "<hr>";

$produk->ubahHarga(7500000);
$produk->tambahStok(5);

echo "<h2>Setelah Perubahan</h2>";

$produk->tampilkanInfo();

?>
