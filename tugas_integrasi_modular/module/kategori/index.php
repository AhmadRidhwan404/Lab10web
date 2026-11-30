
<?php

$result = $conn->query(
    "SELECT * FROM kategori ORDER BY id DESC"
);

?>

<h2>Daftar Kategori</h2>

<p>
    <a href="<?= e(BASE_URL) ?>/kategori/tambah">
        + Tambah Kategori
    </a>
</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php $no = 1; ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <tr>
                <td><?= $no++ ?></td>

                <td><?= e($row['nama']) ?></td>

                <td>

                    <a href="<?= e(BASE_URL) ?>/kategori/ubah?id=<?= (int)$row['id'] ?>">
                        Edit
                    </a>

                    <form action="<?= e(BASE_URL) ?>/kategori/hapus"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Yakin ingin menghapus kategori?')">

                        <input type="hidden" name="id"
                               value="<?= (int)$row['id'] ?>">

                        <button type="submit">Hapus</button>

                    </form>

                </td>
            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="3">Belum ada kategori.</td>
        </tr>

    <?php endif; ?>

</table>
