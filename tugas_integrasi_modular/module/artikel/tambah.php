
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $kategori_id = (int)($_POST["kategori_id"] ?? 0);
    $isi = trim($_POST["isi"] ?? "");
    $status = $_POST["status"] ?? "Draft";

    if (
        $judul === "" ||
        $kategori_id <= 0 ||
        $isi === "" ||
        !in_array($status, ["Draft", "Publikasi"], true)
    ) {

        $pesan = "Semua data wajib diisi dengan benar.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO artikel (judul, kategori_id, isi, status)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "siss",
            $judul,
            $kategori_id,
            $isi,
            $status
        );

        if ($stmt->execute()) {

            $pesan = "Artikel berhasil ditambahkan.";

        } else {

            $pesan = "Gagal menambahkan artikel.";

        }

        $stmt->close();
    }
}

$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama ASC");

?>

<h2>Tambah Artikel</h2>

<p><?= e($pesan) ?></p>

<form method="POST">

    <p>
        <label>Judul Artikel</label><br>
        <input type="text" name="judul" required>
    </p>

    <p>
        <label>Kategori</label><br>

        <select name="kategori_id" required>
            <option value="">Pilih Kategori</option>

            <?php while ($k = $kategori->fetch_assoc()): ?>

                <option value="<?= (int)$k['id'] ?>">
                    <?= e($k['nama']) ?>
                </option>

            <?php endwhile; ?>

        </select>
    </p>

    <p>
        <label>Status</label><br>

        <select name="status">
            <option value="Draft">Draft</option>
            <option value="Publikasi">Publikasi</option>
        </select>
    </p>

    <p>
        <label>Isi Artikel</label><br>
        <textarea name="isi" rows="8" required></textarea>
    </p>

    <button type="submit">Simpan Artikel</button>

    <a href="<?= e(BASE_URL) ?>/artikel/index">Kembali</a>

</form>
