
<?php

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $jenisKelamin = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = $_POST["alamat"] ?? "";

    if (!is_array($hobi)) {
        $hobi = [];
    }

    echo "<h2>Hasil Input Mahasiswa</h2>";

    echo "Nama: " . e($nama) . "<br>";
    echo "Email: " . e($email) . "<br>";
    echo "Jenis Kelamin: " . e($jenisKelamin) . "<br>";
    echo "Agama: " . e($agama) . "<br>";

    echo "Hobi: ";

    foreach ($hobi as $item) {
        echo e($item) . " ";
    }

    echo "<br>";

    echo "Alamat: " . nl2br(e($alamat));

} else {

    echo "Tidak ada data yang dikirim.";

}

?>
