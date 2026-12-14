
<?php

$sql = "
    SELECT artikel.*, kategori.nama AS nama_kategori
    FROM artikel
    LEFT JOIN kategori
        ON artikel.kategori_id = kategori.id
    ORDER BY artikel.id DESC
";

$result = $conn->query($sql);

?>

<h2>Daftar Artikel</h2>

<a href="?">Beranda</a>

<p>
    <a href="<?= e(BASE_URL) ?>/artikel/api-demo">
        + Tambah Artikel
    </a>
</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php $no = 1; ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <tr>
                <td><?= $no++ ?></td>

                <td><?= e($row['judul']) ?></td>

                <td><?= e($row['nama_kategori'] ?? '-') ?></td>

                <td><?= e($row['status']) ?></td>

                <td>
                    <a href="<?= e(BASE_URL) ?>/artikel/ubah?id=<?= (int)$row['id'] ?>">
                        Edit
                    </a>

                    <form action="<?= e(BASE_URL) ?>/artikel/hapus"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Yakin ingin menghapus artikel?')">

                        <input type="hidden" name="id"
                               value="<?= (int)$row['id'] ?>">

                        <button type="submit">Hapus</button>

                    </form>
                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">Belum ada artikel.</td>
        </tr>

    <?php endif; ?>

</table>
