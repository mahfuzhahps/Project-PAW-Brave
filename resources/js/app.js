
const baseUrl = window.savedEventsConfig?.baseUrl || '/event-tersimpan';

// Data contoh untuk menguji tampilan Event Tersimpan.
const seedEvents = [
    {
        id: 1,
        title: 'Kelas Desain Poster: Visual Storytelling',
        category: 'Workshop',
        format: 'Offline',
        faculty: 'FILKOM',
        price: 'Gratis',
        organizer: 'UKM Riset dan Desain UB',
        date: '2026-12-05',
        dateLabel: 'Sabtu, 5 Desember 2026',
        time: '09.00–12.00 WIB',
        location: 'Gedung F FILKOM UB',
        savedAt: 3,
        poster: 'poster-one',
        posterTitle: 'DESIGN\\nMATTERS',
        posterSub: 'VISUAL STORYTELLING',
        description: 'Pelajari prinsip dasar desain poster dan cara menyampaikan pesan melalui visual yang kuat. Dalam sesi ini, peserta akan mengenal komposisi, tipografi, warna, serta praktik membuat poster yang komunikatif.',
        note: 'Bawa laptop dan siapkan beberapa referensi desain poster yang disukai.'
    },
    {
        id: 2,
        title: 'Bazar Karya Mahasiswa',
        category: 'Seminar',
        format: 'Offline',
        faculty: 'FEB',
        price: 'Gratis',
        organizer: 'BEM Fakultas Ekonomi dan Bisnis UB',
        date: '2026-12-08',
        dateLabel: 'Selasa, 8 Desember 2026',
        time: '10.00–16.00 WIB',
        location: 'Gazebo FILKOM UB',
        savedAt: 2,
        poster: 'poster-two',
        posterTitle: 'MAHASISWA\\nBERKARYA',
        posterSub: 'CREATIVE MARKET',
        description: 'Ruang apresiasi dan temu karya mahasiswa yang menghadirkan produk kreatif, karya seni, dan inovasi dari berbagai komunitas kampus. Datang dan dukung karya teman-teman mahasiswa.',
        note: ''
    },
    {
        id: 3,
        title: 'Turnamen Futsal UB 2026',
        category: 'Kompetisi',
        format: 'Offline',
        faculty: 'FISIP',
        price: 'Gratis',
        organizer: 'Unit Aktivitas Futsal UB',
        date: '2026-12-12',
        dateLabel: 'Sabtu, 12 Desember 2026',
        time: '08.00–17.00 WIB',
        location: 'Gor Pertamina UB',
        savedAt: 1,
        poster: 'poster-three',
        posterTitle: 'CAMPUS\\nFUTSAL CUP',
        posterSub: 'UNIVERSITAS BRAWIJAYA',
        description: 'Kompetisi futsal antarmahasiswa yang mempertemukan tim-tim terbaik untuk berkompetisi secara sportif. Saksikan pertandingan seru dan dukung tim favoritmu.',
        note: 'Ajak teman-teman untuk menonton bersama.'
    }
];

// Ambil data dari localStorage jika sudah ada.
// Jika belum ada, gunakan data contoh.
let events = JSON.parse(localStorage.getItem('braveSavedEvents') || 'null') || seedEvents;

let removeTarget = null;
let activeEvent = null;

// Fungsi singkat untuk memilih elemen HTML.
const $ = (selector) => document.querySelector(selector);

// Mengamankan teks sebelum dimasukkan ke HTML.
const escapeHtml = (value = '') =>
    String(value).replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));

// Membuat isi poster event.
const posterMarkup = (event, detail = false) => `
    <div class="poster-design"></div>
    <div class="poster-label">BRAVE • CAMPUS EVENT</div>
    <div class="poster-title">
        ${escapeHtml(event.posterTitle || event.title).replace(/\\n/g, '<br>')}
        <small>${escapeHtml(event.posterSub || 'UNIVERSITAS BRAWIJAYA')}</small>
    </div>
    <div class="poster-footer">
        <span>UNIVERSITAS BRAWIJAYA</span>
        <span class="poster-stamp">BRV<br>26</span>
    </div>
`;

// Menyimpan data event ke localStorage.
function persist() {
    localStorage.setItem('braveSavedEvents', JSON.stringify(events));
}

// Mencari event berdasarkan ID.
function getEvent(id) {
    return events.find(e => e.id === Number(id));
}

// Mengatur halaman mana yang sedang ditampilkan.
function setView(name) {
    document.querySelectorAll('.view').forEach(v => {
        v.classList.add('hidden');
    });

    const target = $(`#${name}View`);

    if (target) {
        target.classList.remove('hidden');
    }
}

// Menampilkan notifikasi singkat.
function showToast(message) {
    const toast = $('#toast');

    toast.textContent = message;
    toast.classList.add('show');

    clearTimeout(showToast.timer);

    showToast.timer = setTimeout(() => {
        toast.classList.remove('show');
    }, 2500);
}

// Mengubah URL dan menampilkan halaman sesuai tujuan.
function route(view = 'list', id = '') {
    const url = new URL(baseUrl, window.location.origin);

    if (view !== 'list') {
        url.searchParams.set('view', view);
    }

    if (id) {
        url.searchParams.set('id', id);
    }

    history.pushState({}, '', url);
    renderRoute();
}

// Membuat satu kartu event.
function renderCard(e) {
    const seedEvent = seedEvents.find(
    item => String(item.id) === String(e.id)
    );

    const faculty = e.faculty || seedEvent?.faculty || '-';
    const price = e.price || seedEvent?.price || 'Gratis';

    return `
        <article
            class="event-card"
            data-event-id="${e.id}"
            tabindex="0"
            role="button"
            aria-label="Lihat detail ${escapeHtml(e.title)}"
        >
            <div class="event-poster ${e.poster}">
                <div class="poster-label">BRAVE CAMPUS EVENT</div>

                <div class="poster-title">
                    ${escapeHtml(e.posterTitle || e.title).replace(/\\n/g, '<br>')}
                </div>

                <div class="poster-footer">
                    UNIVERSITAS BRAWIJAYA
                </div>
            </div>

            <div class="event-card-body">
                <h3>${escapeHtml(e.title)}</h3>

                <div class="event-description">
                    ${escapeHtml(e.category)}
                    · ${escapeHtml(faculty)}
                    · ${escapeHtml(e.format === 'Offline' ? 'Luring' : e.format === 'Online' ? 'Daring' : e.format)}
                </div>

                <div class="event-meta">
                    <span>
                        <b class="meta-icon">▦</b>
                        ${escapeHtml(e.dateLabel)} · ${escapeHtml(e.time)}
                    </span>

                    <span>
                        <b class="meta-icon">⌖</b>
                        ${escapeHtml(e.location)}
                    </span>
                </div>

                <div class="event-price">
                    ${escapeHtml(price)}
                </div>

                <div class="personal-note">
                    <span class="personal-note-label">CATATAN PRIBADI</span>
                    <p>
                        ${e.note
                            ? escapeHtml(e.note)
                            : 'Belum ada catatan pribadi.'}
                    </p>
                </div>

                <div class="card-bottom">
                    <button data-note="${e.id}">
                        Ubah catatan
                    </button>

                    <button class="delete-link" data-remove="${e.id}">
                        Hapus dari tersimpan
                    </button>
                </div>
            </div>
        </article>
    `;
}

// Menampilkan daftar event, sekaligus menjalankan pencarian,
// filter kategori, filter format, dan pengurutan.
function renderList() {
    const query = ($('#searchInput')?.value || '').trim().toLowerCase();
    const cat = $('#categoryFilter')?.value || 'all';
    const faculty = $('#facultyFilter')?.value || 'all';
    const format = $('#formatFilter')?.value || 'all';

    let list = events.filter(e => {
        const matchesCategory =
            cat === 'all' || e.category === cat;

        const matchesFaculty =
            faculty === 'all' || e.faculty === faculty;

        const matchesFormat =
            format === 'all' ||
            e.format === format ||
            (format === 'Gratis' && e.price === 'Gratis') ||
            (format === 'Berbayar' && e.price !== 'Gratis');

        const matchesSearch =
            `${e.title} ${e.organizer} ${e.location}`
                .toLowerCase()
                .includes(query);

        return matchesCategory &&
            matchesFaculty &&
            matchesFormat &&
            matchesSearch;
    });

    list.sort((a, b) => a.savedAt - b.savedAt);

    $('#eventGrid').innerHTML = list.map(renderCard).join('');

    $('#savedCount').textContent = `${events.length} tersimpan`;

    if (events.length === 0) {
        setView('empty');
        return;
    }

    if (list.length === 0) {
        $('#eventGrid').innerHTML = `
            <div class="no-results">
                Tidak ada event yang sesuai dengan pencarianmu.
            </div>
        `;
    }
}

// Menampilkan detail event yang dipilih.
function renderDetail(id) {
    const e = getEvent(id);

    if (!e) {
        route('list');
        return;
    }

    activeEvent = e;

    $('#detailContent').innerHTML = `
        <div class="detail-hero">
            <div class="detail-poster ${e.poster}">
                ${posterMarkup(e, true)}
            </div>

            <div class="detail-summary">
                <div class="detail-chip-row">
                    <span class="saved-chip">♥ Tersimpan</span>
                    <span class="detail-category">
                        ${escapeHtml(e.category)} · ${escapeHtml(e.format)}
                    </span>
                </div>

                <h1>${escapeHtml(e.title)}</h1>

                <div class="organizer">
                    Diselenggarakan oleh
                    <b>${escapeHtml(e.organizer)}</b>
                </div>

                <div class="detail-facts">
                    <span>
                        ▦ ${escapeHtml(e.dateLabel)} · ${escapeHtml(e.time)}
                    </span>
                    <span>
                        ⌖ ${escapeHtml(e.location)}
                    </span>
                </div>

                <div class="detail-actions">
                    <button class="btn btn-secondary" id="detailRemove">
                        ♡ Hapus Simpanan
                    </button>

                    <button class="btn btn-primary" id="openNote">
                        ✎ ${e.note ? 'Edit Catatan' : 'Tambah Catatan'}
                    </button>
                </div>
            </div>
        </div>

        <div class="detail-lower">
            <section class="info-panel">
                <h2>Tentang Event</h2>

                <p>${escapeHtml(e.description)}</p>

                <div class="panel-divider"></div>

                <div class="organizer-label">PENYELENGGARA</div>
                <div class="organizer-name">
                    ${escapeHtml(e.organizer)}
                </div>
            </section>

            <section class="private-note-panel">
                <div class="note-panel-heading">
                    <h2>Catatan Pribadi</h2>
                    <button id="editNoteIcon" aria-label="Edit catatan">✎</button>
                </div>

                <p>Hanya kamu yang dapat melihat catatan ini.</p>

                <div class="note-preview">
                    ${e.note
                        ? escapeHtml(e.note)
                        : 'Belum ada catatan. Tambahkan catatan untuk mengingat hal penting terkait event ini.'
                    }
                </div>

                <button class="btn btn-secondary" id="noteAction">
                    ${e.note ? 'Edit Catatan' : 'Tambah Catatan'} →
                </button>
            </section>
        </div>
    `;

    $('#detailRemove').addEventListener('click', () => openRemove(e.id));
    $('#openNote').addEventListener('click', () => route('note', e.id));
    $('#noteAction').addEventListener('click', () => route('note', e.id));
    $('#editNoteIcon').addEventListener('click', () => route('note', e.id));
}

// Menyiapkan halaman catatan pribadi.
function renderNote(id) {
    const e = getEvent(id);

    if (!e) {
        route('list');
        return;
    }

    activeEvent = e;

    $('#noteEventContext').innerHTML = `
        <div class="context-thumb ${e.poster}"></div>
        <div>
            <b>${escapeHtml(e.title)}</b>
            <small>
                ${escapeHtml(e.dateLabel)} · ${escapeHtml(e.location)}
            </small>
        </div>
    `;

    $('#noteTextarea').value = e.note || '';

    $('#charCount').textContent =
        `${$('#noteTextarea').value.length}/1000`;

    $('#noteBack').onclick = (ev) => {
        ev.preventDefault();
        route('detail', e.id);
    };
}

// Menentukan halaman berdasarkan URL.
function renderRoute() {
    const params = new URLSearchParams(location.search);
    const view = params.get('view') || 'list';
    const id = params.get('id');

    if (view === 'detail') {
        setView('detail');
        renderDetail(id);
        return;
    }

    if (view === 'note') {
        setView('note');
        renderNote(id);
        return;
    }

    if (view === 'empty' && events.length === 0) {
        setView('empty');
        return;
    }

    setView('list');
    renderList();
}

// Membuka modal konfirmasi hapus.
function openRemove(id) {
    removeTarget = Number(id);

    const e = getEvent(id);

    $('#removeDescription').textContent =
        `“${e?.title || 'Event ini'}” akan dihapus dari daftar event tersimpanmu. Event aslinya tidak akan dihapus.`;

    $('#removeModal').classList.remove('hidden');
}

// Menutup modal konfirmasi hapus.
function closeRemove() {
    $('#removeModal').classList.add('hidden');
    removeTarget = null;
}

// Menangani klik pada kartu, tombol hapus, dan tombol detail.
document.addEventListener('click', (ev) => {
    const remove = ev.target.closest('[data-remove]');

    if (remove) {
        ev.stopPropagation();
        openRemove(remove.dataset.remove);
        return;
    }

    const detail = ev.target.closest('[data-detail]');

    const noteButton = ev.target.closest('[data-note]');

    if (noteButton) {
        ev.stopPropagation();
        route('note', noteButton.dataset.note);
        return;
    }

    if (detail) {
        ev.stopPropagation();
        route('detail', detail.dataset.detail);
        return;
    }

    const card = ev.target.closest('[data-event-id]');

    if (card && !ev.target.closest('button')) {
        route('detail', card.dataset.eventId);
    }

    if (ev.target.matches('[data-close-modal]')) {
        closeRemove();
    }
});

// Mendukung navigasi keyboard dan tombol Escape.
document.addEventListener('keydown', (ev) => {
    const card = ev.target.closest?.('[data-event-id]');

    if (card && (ev.key === 'Enter' || ev.key === ' ')) {
        ev.preventDefault();
        route('detail', card.dataset.eventId);
    }

    if (ev.key === 'Escape') {
        closeRemove();
    }
});

// Menghapus event setelah pengguna menekan tombol konfirmasi.
$('#confirmRemove').addEventListener('click', () => {
    if (removeTarget !== null) {
        events = events.filter(e => e.id !== removeTarget);

        persist();
        closeRemove();

        const params = new URLSearchParams(location.search);

        if (params.get('view') === 'detail') {
            route('list');
        } else {
            renderRoute();
        }

        showToast('Event dihapus dari daftar tersimpan.');
    }
});

// Mengaktifkan pencarian langsung saat pengguna mengetik.
$('#searchInput').addEventListener('input', renderList);

// Mengaktifkan filter dan pengurutan.
['categoryFilter', 'facultyFilter', 'formatFilter'].forEach(id => {
    $('#' + id).addEventListener('change', renderList);
});

// Memperbarui penghitung karakter catatan.
$('#noteTextarea').addEventListener('input', () => {
    $('#charCount').textContent =
        `${$('#noteTextarea').value.length}/1000`;
});

// Menyimpan catatan pribadi.
$('#saveNote').addEventListener('click', () => {
    if (!activeEvent) return;

    activeEvent.note = $('#noteTextarea').value.trim();

    persist();

    showToast('Catatan berhasil disimpan.');

    route('detail', activeEvent.id);
});

// Membatalkan perubahan catatan.
$('#cancelNote').addEventListener('click', () => {
    if (activeEvent) {
        route('detail', activeEvent.id);
    } else {
        route('list');
    }
});

// Menangani tombol Back dan Forward browser.
window.addEventListener('popstate', renderRoute);

// Menampilkan halaman sesuai URL saat pertama kali dibuka.
renderRoute();

