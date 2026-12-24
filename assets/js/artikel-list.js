const app = document.getElementById('artikel-app');
const API = app.dataset.api;
const BASE = app.dataset.base;
const IS_LOGIN = app.dataset.login === '1';

const keywordInput = document.getElementById('keyword');
const listContainer = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement = document.getElementById('status');

let currentPage = 1;
let debounceTimer = null;
let requestId = 0; // hanya respons terbaru yang boleh menimpa tampilan

async function loadArticles(page = 1) {
    currentPage = page;
    const keyword = keywordInput.value.trim();
    const thisRequest = ++requestId;

    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({ q: keyword, page: String(currentPage) });

    try {
        const response = await fetch(`${API}?${params}`, { headers: { Accept: 'application/json' } });
        const result = await response.json().catch(() => null);
        if (!response.ok || !result || !result.success) {
            throw new Error(result?.message || `HTTP ${response.status}`);
        }
        if (thisRequest !== requestId) return;

        currentPage = result.pagination.current_page;
        renderArticles(result.data);
        renderPagination(result.pagination);
        statusElement.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
        if (thisRequest !== requestId) return;
        listContainer.textContent = 'Data gagal dimuat.';
        paginationContainer.replaceChildren();
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
        console.error(error);
    }
}

function cell(row, content) {
    const td = document.createElement('td');
    if (content instanceof Node) td.append(content);
    else td.textContent = content; // textContent: data tampil sebagai teks, bukan HTML
    row.append(td);
    return td;
}

function renderArticles(items) {
    listContainer.replaceChildren();

    if (items.length === 0) {
        listContainer.textContent = 'Data tidak ditemukan.';
        return;
    }

    const table = document.createElement('table');
    const head = table.insertRow();
    ['Judul', 'Isi'].concat(IS_LOGIN ? ['Aksi'] : []).forEach((nama) => {
        const th = document.createElement('th');
        th.textContent = nama;
        head.append(th);
    });

    items.forEach((item) => {
        const row = table.insertRow();
        cell(row, item.judul);
        cell(row, item.isi);

        if (IS_LOGIN) {
            const aksi = document.createElement('div');

            const ubah = document.createElement('a');
            ubah.href = `${BASE}/artikel/ubah?id=${encodeURIComponent(item.id)}`;
            ubah.textContent = 'Ubah';

            // Hapus tetap lewat POST ke modul Praktikum 10-11
            const form = document.createElement('form');
            form.method = 'post';
            form.action = `${BASE}/artikel/hapus`;
            form.className = 'inline';
            form.addEventListener('submit', (e) => {
                if (!confirm('Hapus artikel ini?')) e.preventDefault();
            });
            const id = document.createElement('input');
            id.type = 'hidden';
            id.name = 'id';
            id.value = item.id;
            const tombol = document.createElement('button');
            tombol.type = 'submit';
            tombol.textContent = 'Hapus';
            form.append(id, tombol);

            aksi.append(ubah, form);
            cell(row, aksi);
        }
    });

    listContainer.append(table);
}

function renderPagination(info) {
    paginationContainer.replaceChildren();
    if (info.total_pages <= 1) return;

    const prev = document.createElement('button');
    prev.type = 'button';
    prev.textContent = 'Sebelumnya';
    prev.disabled = info.current_page <= 1;
    prev.addEventListener('click', () => loadArticles(info.current_page - 1));

    const label = document.createElement('span');
    label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;

    const next = document.createElement('button');
    next.type = 'button';
    next.textContent = 'Berikutnya';
    next.disabled = info.current_page >= info.total_pages;
    next.addEventListener('click', () => loadArticles(info.current_page + 1));

    paginationContainer.append(prev, label, next);
}

// Debounce: request dikirim setelah pengguna berhenti mengetik 350 ms
keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadArticles(1), 350); // kata kunci baru mulai dari halaman 1
});

loadArticles(1);
