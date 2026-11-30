
<?php

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare(
    "SELECT * FROM artikel WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$artikel = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan.</h2>";
    return;
}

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

        $pesan = "Data belum lengkap atau tidak valid.";

    } else {

        $update = $conn->prepare(
            "UPDATE artikel
             SET judul = ?, kategori_id = ?, isi = ?, status = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "sissi",
            $judul,
            $kategori_id,
            $isi,
            $status,
            $id
        );

        if ($update->execute()) {

            $pesan = "Artikel berhasil diperbarui.";

            $artikel["judul"] = $judul;
            $artikel["kategori_id"] = $kategori_id;
            $artikel["isi"] = $isi;
            $artikel["status"] = $status;

        } else {

            $pesan = "Gagal memperbarui artikel.";

        }

        $update->close();
    }
}

$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama ASC");

?>

<h2>Ubah Artikel</h2>

<p><?= e($pesan) ?></p>

<form method="POST">

    <p>
        <label>Judul Artikel</label><br>

        <input type="text" name="judul"
               value="<?= e($artikel['judul']) ?>" required>
    </p>

    <p>
        <label>Kategori</label><br>

        <select name="kategori_id" required>

            <?php while ($k = $kategori->fetch_assoc()): ?>

                <option value="<?= (int)$k['id'] ?>"
                    <?= $artikel['kategori_id'] == $k['id'] ? 'selected' : '' ?>>

                    <?= e($k['nama']) ?>

                </option>

            <?php endwhile; ?>

        </select>
    </p>

    <p>
        <label>Status</label><br>

        <select name="status">

            <option value="Draft"
                <?= $artikel['status'] === 'Draft' ? 'selected' : '' ?>>
                Draft
            </option>

            <option value="Publikasi"
                <?= $artikel['status'] === 'Publikasi' ? 'selected' : '' ?>>
                Publikasi
            </option>

        </select>
    </p>

    <p>
        <label>Isi Artikel</label><br>

        <textarea name="isi" rows="8" required><?= e($artikel['isi']) ?></textarea>
    </p>

    <button type="submit">Simpan Perubahan</button>

    <a href="<?= e(BASE_URL) ?>/artikel/index">Kembali</a>

</form>
