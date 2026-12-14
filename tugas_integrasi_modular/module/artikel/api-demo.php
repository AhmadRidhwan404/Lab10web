
<h2>Demo REST API - Daftar Artikel</h2>

<p>
    Halaman ini mengambil data artikel dari REST API
    menggunakan Fetch JavaScript.
</p>


<hr>

<h3>Daftar Artikel dari API</h3>

<div id="daftar-artikel" aria-live="polite">
    Data sedang dimuat...
</div>

<h3>Tambah Artikel via API</h3>

<form id="form-artikel">

    <p>
        <label>Judul Artikel</label><br>
        <input type="text" id="judul" required>
    </p>

    <p>
        <label>Kategori</label><br>
        <select id="kategori_id" required>
            <option value="">Pilih Kategori</option>
            <option value="1">Teknologi</option>
            <option value="2">Pendidikan</option>
            <option value="3">Pemrograman</option>
        </select>
    </p>

    <p>
        <label>Status</label><br>
        <select id="status">
            <option value="Draft">Draft</option>
            <option value="Publikasi">Publikasi</option>
        </select>
    </p>

    <p>
        <label>Isi Artikel</label><br>
        <textarea id="isi" rows="5" required></textarea>
    </p>

    <button type="submit">Simpan Artikel</button>

</form>

<p id="pesan-api" aria-live="polite"></p>

<script
    src="<?= e(BASE_URL) ?>/assets/js/artikel-api.js"
    defer>
</script>

<script
    src="<?= e(BASE_URL) ?>/assets/js/artikel-post.js"
    defer>
</script>
