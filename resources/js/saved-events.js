const config = window.savedEventsConfig || {};

const baseUrl = config.baseUrl || '/event-tersimpan';

let events = (config.events || []).map(event => ({
    ...event,

    format: ({
        luring: 'Offline',
        daring: 'Online',
        hybrid: 'Hybrid',
    })[String(event.format || '').toLowerCase()] || event.format,

    savedAt: event.bookmark_id,
    note: event.note || '',
}));

let removeTarget = null;
let activeEvent = null;

const $ = (selector) => document.querySelector(selector);

const escapeHtml = (value = '') =>
    String(value).replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));

const posterMarkup = (event, detail = false) => `
    <div class="poster-design"></div>
    <div class="poster-label">BRAVE • CAMPUS EVENT</div>
    <div class="poster-title">
        ${escapeHtml(event.posterTitle || event.title).replace(/\n/g, '<br>')}
        <small>${escapeHtml(event.posterSub || 'UNIVERSITAS BRAWIJAYA')}</small>
    </div>
    <div class="poster-footer">
        <span>UNIVERSITAS BRAWIJAYA</span>
        <span class="poster-stamp">BRV<br>26</span>
    </div>
`;

async function sendRequest(url, method, data = null) {
    const options = {
        method,
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': config.csrfToken,
        },
    };

    if (data !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || 'Terjadi kesalahan.');
    }

    return result;
}

function getEvent(id) {
    return events.find(e => e.id === Number(id));
}

function setView(name) {
    document.querySelectorAll('.view').forEach(v => {
        v.classList.add('hidden');
    });

    const target = $(`#${name}View`);

    if (target) {
        target.classList.remove('hidden');
    }
}

function showToast(message) {
    const toast = $('#toast');

    toast.textContent = message;
    toast.classList.add('show');

    clearTimeout(showToast.timer);

    showToast.timer = setTimeout(() => {
        toast.classList.remove('show');
    }, 2500);
}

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

function renderCard(e) {
    const formatLabel = ({
        luring: 'Luring',
        daring: 'Daring',
        hybrid: 'Hybrid',
        offline: 'Luring',
        online: 'Daring',
    })[String(e.format || '').toLowerCase()] || e.format || '-';

    // Mengambil poster asli dari database
    const poster = e.poster_url
        ? `<img src="${escapeHtml(e.poster_url)}"
                alt="Poster ${escapeHtml(e.title)}"
                loading="lazy">`
        : '';

    // Menampilkan harga event
    const feeLabel = e.price === 'Gratis'
        ? 'Gratis'
        : (e.price_amount
            ? `Rp${Number(e.price_amount).toLocaleString('id-ID')}`
            : 'Berbayar');

    return `
        <article
            class="brave-event-card saved-event-card"
            data-event-id="${e.id}"
        >
            <div class="brave-event-poster">
                ${poster}
            </div>

            <div class="brave-event-content">

                <span class="brave-event-category">
                    ${escapeHtml(e.category || 'Tanpa Kategori')}
                </span>

                <h3>${escapeHtml(e.title)}</h3>

                <div class="saved-event-subtitle">
                    ${escapeHtml(e.faculty || '-')}
                    ·
                    ${escapeHtml(formatLabel)}
                </div>

                <div class="brave-event-meta">
                    <span>
                        📅 ${escapeHtml(e.dateLabel || '-')}
                        · ${escapeHtml(e.time || '')}
                    </span>

                    <span>
                        📍 ${escapeHtml(e.location || '-')}
                    </span>

                    <span>
                        💰 ${escapeHtml(feeLabel)}
                    </span>
                </div>

                <div class="saved-event-note">
                    <strong>Catatan pribadi</strong>

                    <p>
                        ${e.note
                            ? escapeHtml(e.note)
                            : 'Belum ada catatan pribadi.'
                        }
                    </p>
                </div>

                <div class="brave-event-actions saved-event-actions">

                    <button
                        type="button"
                        class="brave-event-link"
                        data-detail="${e.id}"
                    >
                        Lihat Detail Event
                    </button>

                    <button
                        type="button"
                        class="brave-bookmark-button saved"
                        data-remove="${e.id}"
                        aria-label="Hapus dari tersimpan"
                        title="Hapus dari tersimpan"
                    >
                        ♥
                    </button>

                </div>

                <div class="saved-event-note-actions">

                    <button
                        type="button"
                        data-note="${e.id}"
                    >
                        Ubah catatan
                    </button>

                    <button
                        type="button"
                        class="delete-link"
                        data-remove="${e.id}"
                    >
                        Hapus dari tersimpan
                    </button>

                </div>

            </div>
        </article>
    `;
}

function renderList() {
    const query = ($('#searchInput')?.value || '').trim().toLowerCase();
    const cat = $('#categoryFilter')?.value || 'all';
    const faculty = $('#facultyFilter')?.value || 'all';
    const format = $('#formatFilter')?.value || 'all';

    let list = events.filter(e => {
        const matchesCategory =
            cat === 'all' || e.category === cat;

        const matchesFaculty =
            faculty === 'all' ||
            e.faculty === faculty;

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

function renderDetail(id) {
    const e = getEvent(id);

    if (!e) {
        route('list');
        return;
    }

    activeEvent = e;

    const formatLabel = ({
        luring: 'Luring',
        daring: 'Daring',
        hybrid: 'Hybrid',
        offline: 'Luring',
        online: 'Daring',
    })[String(e.format || '').toLowerCase()] || e.format || '-';

    const feeLabel = e.price === 'Gratis'
        ? 'Gratis'
        : (e.price_amount
            ? `Rp${Number(e.price_amount).toLocaleString('id-ID')}`
            : 'Berbayar');

    // Poster asli event
    const poster = e.poster_url
        ? `
            <img
                class="saved-detail-poster-image"
                src="${escapeHtml(e.poster_url)}"
                alt="Poster ${escapeHtml(e.title)}"
            >
        `
        : `
            <div class="saved-detail-poster-placeholder">
                Poster event belum tersedia
            </div>
        `;

    // Tombol pendaftaran hanya muncul jika URL tersedia
    const registrationAction = e.registration_url
        ? `
            <a
                class="brave-button saved-register-button"
                href="${escapeHtml(e.registration_url)}"
                target="_blank"
                rel="noopener noreferrer"
            >
                Daftar event ↗
            </a>
        `
        : '';

    // Link pertemuan daring jika tersedia
    const meetingAction = e.meeting_url
        ? `
            <a
                class="brave-event-link"
                href="${escapeHtml(e.meeting_url)}"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka tautan pertemuan ↗
            </a>
        `
        : '';

    $('#detailContent').innerHTML = `
        <article class="brave-detail saved-event-detail">

            <div class="saved-detail-top">

                <div class="saved-detail-poster">
                    ${poster}
                </div>

                <div class="saved-detail-summary">

                    <div class="saved-detail-badges">

                        <span class="brave-event-category">
                            ${escapeHtml(e.category || 'Tanpa Kategori')}
                        </span>

                        <span class="saved-status-chip">
                            ♥ Tersimpan
                        </span>

                    </div>

                    <h1>${escapeHtml(e.title)}</h1>

                    <p class="saved-detail-organizer">
                        Diselenggarakan oleh
                        <strong>
                            ${escapeHtml(e.organizer || '-')}
                        </strong>
                    </p>

                    <div class="brave-event-meta saved-detail-meta">

                        <span>
                            🏛️ ${escapeHtml(e.faculty || '-')}
                            · ${escapeHtml(formatLabel)}
                        </span>

                        <span>
                            📅 ${escapeHtml(e.dateLabel || '-')}
                            · ${escapeHtml(e.time || '')}
                        </span>

                        <span>
                            📍 ${escapeHtml(e.location || '-')}
                        </span>

                        <span>
                            💰 ${escapeHtml(feeLabel)}
                        </span>

                    </div>

                    <div class="saved-detail-actions">

                        ${registrationAction}

                        ${meetingAction}

                        <button
                            class="brave-bookmark-button saved"
                            id="detailRemove"
                            type="button"
                        >
                            ♥ Hapus dari tersimpan
                        </button>

                        <button
                            class="brave-event-link"
                            id="openNote"
                            type="button"
                        >
                            ${e.note
                                ? 'Edit catatan pribadi'
                                : 'Tambah catatan pribadi'
                            }
                        </button>

                    </div>

                </div>

            </div>

            <section class="saved-detail-description">

                <h2>Tentang Event</h2>

                <p>
                    ${escapeHtml(
                        e.description || 'Belum ada deskripsi event.'
                    )}
                </p>

            </section>

            <section class="saved-detail-private-note">

                <div>
                    <h2>Catatan Pribadi</h2>

                    <p>
                        Catatan ini hanya dapat dilihat olehmu.
                    </p>
                </div>

                <div class="saved-detail-note-content">
                    ${e.note
                        ? escapeHtml(e.note)
                        : 'Belum ada catatan pribadi.'
                    }
                </div>

                <button
                    class="brave-event-link"
                    id="noteAction"
                    type="button"
                >
                    ${e.note
                        ? 'Ubah catatan'
                        : 'Tambah catatan'
                    }
                </button>

            </section>

        </article>
    `;

    $('#detailRemove').addEventListener('click', () => {
        openRemove(e.id);
    });

    $('#openNote').addEventListener('click', () => {
        route('note', e.id);
    });

    $('#noteAction').addEventListener('click', () => {
        route('note', e.id);
    });
}

function renderNote(id) {
    const e = getEvent(id);

    if (!e) {
        route('list');
        return;
    }

    activeEvent = e;

    $('#noteEventContext').innerHTML = `
        <div class="context-thumb">
            ${e.poster_url
                ? `<img src="${escapeHtml(e.poster_url)}" alt="">`
                : ""
            }
        </div>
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

function openRemove(id) {
    removeTarget = Number(id);

    const e = getEvent(id);

    $('#removeDescription').textContent =
        `“${e?.title || 'Event ini'}” akan dihapus dari daftar event tersimpanmu. Event aslinya tidak akan dihapus.`;

    $('#removeModal').classList.remove('hidden');
}

function closeRemove() {
    $('#removeModal').classList.add('hidden');
    removeTarget = null;
}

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

$('#confirmRemove').addEventListener('click', async () => {
    if (removeTarget === null) return;

    const eventId = removeTarget;
    const button = $('#confirmRemove');

    button.disabled = true;

    try {
        const url = config.deleteUrl.replace('__ID__', eventId);

        await sendRequest(url, 'DELETE');

        events = events.filter(e => Number(e.id) !== Number(eventId));

        closeRemove();

        const params = new URLSearchParams(location.search);

        if (params.get('view') === 'detail') {
            route('list');
        } else {
            renderRoute();
        }

        showToast('Event berhasil dihapus dari daftar tersimpan.');
    } catch (error) {
        showToast(error.message || 'Gagal menghapus event.');
    } finally {
        button.disabled = false;
    }
});

$('#searchInput').addEventListener('input', renderList);

['categoryFilter', 'facultyFilter', 'formatFilter'].forEach(id => {
    $('#' + id).addEventListener('change', renderList);
});

$('#noteTextarea').addEventListener('input', () => {
    $('#charCount').textContent =
        `${$('#noteTextarea').value.length}/1000`;
});

$('#saveNote').addEventListener('click', async () => {
    if (!activeEvent) return;

    const button = $('#saveNote');
    const note = $('#noteTextarea').value.trim();

    button.disabled = true;

    try {
        const url = config.noteUrl.replace('__ID__', activeEvent.id);

        const result = await sendRequest(url, 'PUT', { note });

        activeEvent.note = result.note || '';

        const savedEvent = events.find(
            event => Number(event.id) === Number(activeEvent.id)
        );

        if (savedEvent) {
            savedEvent.note = activeEvent.note;
        }

        showToast('Catatan berhasil disimpan.');

        route('detail', activeEvent.id);
    } catch (error) {
        showToast(error.message || 'Gagal menyimpan catatan.');
    } finally {
        button.disabled = false;
    }
});

$('#cancelNote').addEventListener('click', () => {
    if (activeEvent) {
        route('detail', activeEvent.id);
    } else {
        route('list');
    }
});

window.addEventListener('popstate', renderRoute);

renderRoute();
