
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const data = {
            judul: document.getElementById('judul').value.trim(),
            kategori_id: Number(document.getElementById('kategori_id').value),
            isi: document.getElementById('isi').value.trim(),
            status: document.getElementById('status').value
        };

        pesan.textContent = 'Mengirim data...';

        try {
            const response = await fetch(
                '/Lab10Web/tugas_integrasi_modular/api/artikel.php',
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            pesan.textContent = result.message;

            form.reset();

            // Memperbarui daftar artikel tanpa reload halaman
            await loadArtikel();

        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
            console.error(error);
        }
    });
});
