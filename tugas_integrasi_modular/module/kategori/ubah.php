
<?php

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare(
    "SELECT * FROM kategori WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$kategori = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$kategori) {
    echo "<h2>Kategori tidak ditemukan.</h2>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");

    if ($nama === "") {

        $pesan = "Nama kategori wajib diisi.";

    } else {

        $update = $conn->prepare(
            "UPDATE kategori SET nama = ? WHERE id = ?"
        );

        $update->bind_param("si", $nama, $id);

        if ($update->execute()) {

            $pesan = "Kategori berhasil diperbarui.";
            $kategori["nama"] = $nama;

        } else {

            $pesan = "Gagal memperbarui kategori.";

        }

        $update->close();
    }
}

?>

<h2>Ubah Kategori</h2>

<p><?= e($pesan) ?></p>

<form method="POST">

    <p>
        <label>Nama Kategori</label><br>

        <input type="text" name="nama"
               value="<?= e($kategori['nama']) ?>" required>
    </p>

    <button type="submit">Simpan Perubahan</button>

    <a href="<?= e(BASE_URL) ?>/kategori/index">Kembali</a>

</form>
