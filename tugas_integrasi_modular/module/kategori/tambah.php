
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");

    if ($nama === "") {

        $pesan = "Nama kategori wajib diisi.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO kategori (nama) VALUES (?)"
        );

        $stmt->bind_param("s", $nama);

        if ($stmt->execute()) {

            $pesan = "Kategori berhasil ditambahkan.";

        } else {

            $pesan = "Gagal menambahkan kategori.";

        }

        $stmt->close();
    }
}

?>

<h2>Tambah Kategori</h2>

<p><?= e($pesan) ?></p>

<form method="POST">

    <p>
        <label>Nama Kategori</label><br>

        <input type="text" name="nama" required>
    </p>

    <button type="submit">Simpan Kategori</button>

    <a href="<?= e(BASE_URL) ?>/kategori/index">Kembali</a>

</form>
