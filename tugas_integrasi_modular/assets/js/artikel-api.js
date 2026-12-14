
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');

    if (!container) return;

    container.textContent = 'Memuat data artikel...';

    try {
        const response = await fetch(
            '/Lab10Web/tugas_integrasi_modular/api/artikel.php'
        );

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((artikel) => {
            const item = document.createElement('article');

            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            const status = document.createElement('small');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            status.textContent = 'Status: ' + artikel.status;

            item.append(judul, isi, status);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);
