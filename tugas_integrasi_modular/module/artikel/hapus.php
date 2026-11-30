
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<h2>Metode tidak diizinkan.</h2>";
    return;
}

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    echo "<h2>ID artikel tidak valid.</h2>";
    return;
}

$stmt = $conn->prepare(
    "DELETE FROM artikel WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {

    echo "<h2>Artikel berhasil dihapus.</h2>";

} else {

    echo "<h2>Artikel gagal dihapus atau tidak ditemukan.</h2>";

}

$stmt->close();

?>

<a href="<?= e(BASE_URL) ?>/artikel/index">
    Kembali ke Daftar Artikel
</a>
