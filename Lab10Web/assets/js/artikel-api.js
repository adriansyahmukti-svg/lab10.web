const API_URL = '/Lab10Web/api/artikel.php';

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    if (!container) return;

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.className = 'artikel-card';

            const judul = document.createElement('h3');
            judul.textContent = artikel.judul;

            const isi = document.createElement('p');
            isi.textContent = artikel.isi;

            const actions = document.createElement('div');
            actions.className = 'artikel-actions';

            const btnEdit = document.createElement('button');
            btnEdit.type = 'button';
            btnEdit.className = 'btn btn-edit';
            btnEdit.textContent = 'Edit';
            btnEdit.addEventListener('click', () => startEditArtikel(artikel));

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.className = 'btn btn-delete';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', () => hapusArtikel(artikel.id));

            actions.append(btnEdit, btnHapus);
            item.append(judul, isi, actions);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function startEditArtikel(artikel) {
    const idInput = document.getElementById('artikel-id');
    const judulInput = document.getElementById('judul');
    const isiInput = document.getElementById('isi');
    const btnSubmit = document.getElementById('btn-submit-artikel');
    const btnBatal = document.getElementById('btn-batal-edit');

    if (!idInput || !judulInput || !isiInput) return;

    idInput.value = artikel.id;
    judulInput.value = artikel.judul;
    isiInput.value = artikel.isi;
    if (btnSubmit) btnSubmit.textContent = 'Perbarui Artikel';
    if (btnBatal) btnBatal.style.display = 'inline-block';
    judulInput.focus();
}

function resetFormArtikel() {
    const form = document.getElementById('form-artikel');
    const idInput = document.getElementById('artikel-id');
    const btnSubmit = document.getElementById('btn-submit-artikel');
    const btnBatal = document.getElementById('btn-batal-edit');

    if (form) form.reset();
    if (idInput) idInput.value = '';
    if (btnSubmit) btnSubmit.textContent = 'Simpan Artikel';
    if (btnBatal) btnBatal.style.display = 'none';
}

async function hapusArtikel(id) {
    const pesan = document.getElementById('pesan-api');
    if (!confirm('Yakin ingin menghapus artikel ini?')) return;

    if (pesan) pesan.textContent = 'Menghapus data...';

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-Token': getCsrfToken()
            }
        });

        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        if (pesan) pesan.textContent = result.message;
        await loadArtikel();
    } catch (error) {
        if (pesan) pesan.textContent = 'Gagal: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    const btnBatal = document.getElementById('btn-batal-edit');

    if (btnBatal) {
        btnBatal.addEventListener('click', resetFormArtikel);
    }

    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const idInput = document.getElementById('artikel-id');
            const editId = idInput ? idInput.value.trim() : '';
            const payload = {
                judul: document.getElementById('judul').value.trim(),
                isi: document.getElementById('isi').value.trim()
            };

            const pesan = document.getElementById('pesan-api');
            pesan.textContent = 'Mengirim data...';

            const isEdit = editId !== '';
            const targetUrl = isEdit ? `${API_URL}?id=${encodeURIComponent(editId)}` : API_URL;
            const httpMethod = isEdit ? 'PUT' : 'POST';

            try {
                const response = await fetch(targetUrl, {
                    method: httpMethod,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || `HTTP ${response.status}`);
                }

                pesan.textContent = result.message;
                resetFormArtikel();
                await loadArtikel();
            } catch (error) {
                pesan.textContent = 'Gagal: ' + error.message;
                console.error(error);
            }
        });
    }
});
