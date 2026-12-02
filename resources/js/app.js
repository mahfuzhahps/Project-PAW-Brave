document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-bookmark-button]');

    if (!button || button.disabled) {
        return;
    }

    const eventId = button.dataset.eventId;
    const isSaved = button.dataset.saved === 'true';
    const url = `/events/${eventId}/bookmark`;

    button.disabled = true;

    try {
        const response = await fetch(url, {
            method: isSaved ? 'DELETE' : 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal menyimpan event.');
        }

        button.dataset.saved = result.is_saved ? 'true' : 'false';
        button.textContent = result.is_saved ? 'Tersimpan' : 'Simpan Event';
        button.classList.toggle('saved', result.is_saved);

    } catch (error) {
        alert(error.message || 'Terjadi kesalahan.');
    } finally {
        button.disabled = false;
    }
});