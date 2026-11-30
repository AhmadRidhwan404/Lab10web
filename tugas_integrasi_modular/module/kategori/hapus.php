
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<h2>Metode tidak diizinkan.</h2>";
    return;
}

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    echo "<h2>ID kategori tidak valid.</h2>";
    return;
}

try {

    $stmt = $conn->prepare(
        "DELETE FROM kategori WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {

        echo "<h2>Kategori berhasil dihapus.</h2>";

    } else {

        echo "<h2>Kategori tidak ditemukan.</h2>";

    }

    $stmt->close();

} catch (mysqli_sql_exception $e) {

    echo "<h2>Kategori tidak bisa dihapus karena masih digunakan artikel.</h2>";

}

?>

<a href="<?= e(BASE_URL) ?>/kategori/index">
    Kembali ke Daftar Kategori
</a>
