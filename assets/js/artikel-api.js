const app = document.getElementById('app-api');
const API = app.dataset.api;
const CSRF = app.dataset.csrf;
const IS_LOGIN = CSRF !== '';

const form = document.getElementById('form-artikel');
const inputId = document.getElementById('id');
const inputJudul = document.getElementById('judul');
const inputIsi = document.getElementById('isi');
const btnSimpan = document.getElementById('btn-simpan');
const btnBatal = document.getElementById('btn-batal');
const pesan = document.getElementById('pesan-api');
const daftar = document.getElementById('daftar-artikel');

// Satu fungsi untuk semua request: cek response.ok dan success
async function request(url, method = 'GET', payload = null) {
    const options = { method, headers: { Accept: 'application/json' } };
    if (method !== 'GET') {
        options.headers['X-CSRF-Token'] = CSRF;
    }
    if (payload) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
    }

    const response = await fetch(url, options);
    const result = await response.json().catch(() => null);
    if (!response.ok || !result?.success) {
        throw new Error(result?.message || `HTTP ${response.status}`);
    }
    return result;
}

function tombol(label, kelas, aksi) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = kelas;
    button.textContent = label;
    button.addEventListener('click', aksi);
    return button;
}

// GET
async function loadArtikel() {
    daftar.textContent = 'Memuat data...';
    try {
        const result = await request(API);
        daftar.replaceChildren();

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h4');
            const isi = document.createElement('p');

            // textContent: karakter HTML tampil sebagai teks, tidak dieksekusi
            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            item.append(judul, isi);

            if (IS_LOGIN) {
                item.append(
                    tombol('Ubah', 'secondary', () => mulaiUbah(artikel)),
                    tombol('Hapus', 'danger', () => hapusArtikel(artikel))
                );
            }
            daftar.appendChild(item);
        });

        if (result.data.length === 0) {
            daftar.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        daftar.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function mulaiUbah(artikel) {
    inputId.value = artikel.id;
    inputJudul.value = artikel.judul;
    inputIsi.value = artikel.isi;
    btnSimpan.textContent = 'Perbarui Artikel';
    btnBatal.hidden = false;
    inputJudul.focus();
}

function resetForm() {
    form.reset();
    inputId.value = '';
    btnSimpan.textContent = 'Simpan Artikel';
    btnBatal.hidden = true;
}

// DELETE
async function hapusArtikel(artikel) {
    if (!confirm(`Hapus artikel "${artikel.judul}"?`)) return;
    try {
        const result = await request(`${API}?id=${artikel.id}`, 'DELETE');
        pesan.textContent = result.message;
        if (inputId.value === String(artikel.id)) resetForm();
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
}

// POST (tambah) dan PUT (ubah)
form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const id = inputId.value;
    const payload = { judul: inputJudul.value.trim(), isi: inputIsi.value.trim() };

    pesan.textContent = 'Mengirim data...';
    btnSimpan.disabled = true;
    try {
        const result = await request(id ? `${API}?id=${id}` : API, id ? 'PUT' : 'POST', payload);
        pesan.textContent = result.message;
        resetForm();
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    } finally {
        btnSimpan.disabled = false;
    }
});

btnBatal.addEventListener('click', resetForm);
loadArtikel();
