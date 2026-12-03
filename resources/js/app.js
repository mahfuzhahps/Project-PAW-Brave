
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-bookmark-button]');

    if (!button || button.disabled) {
        return;
    }

    const eventId = button.dataset.eventId;
    const isSaved = button.dataset.saved === 'true';
    const url = `/events/${eventId}/bookmark`;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!csrfToken) {
        alert('Token keamanan tidak ditemukan. Silakan refresh halaman.');
        return;
    }

    button.disabled = true;

    try {
        const response = await fetch(url, {
            method: isSaved ? 'DELETE' : 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal menyimpan event.');
        }

        const newSavedState = result.is_saved;
        const label = newSavedState
            ? 'Hapus dari tersimpan'
            : 'Simpan event';

        button.dataset.saved = newSavedState ? 'true' : 'false';
        button.classList.toggle('saved', newSavedState);

        const icon = button.querySelector('span');

        if (icon) {
            icon.textContent = newSavedState ? '♥' : '♡';
        }

        button.setAttribute('aria-label', label);
        button.setAttribute('aria-pressed', newSavedState ? 'true' : 'false');
        button.title = label;

    } catch (error) {
        alert(error.message || 'Terjadi kesalahan.');
    } finally {
        button.disabled = false;
    }
});
