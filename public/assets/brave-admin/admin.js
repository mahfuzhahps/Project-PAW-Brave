document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-open-dialog]');
    if (opener) {
        const dialog = document.getElementById(opener.dataset.openDialog);
        if (dialog instanceof HTMLDialogElement) dialog.showModal();
    }
    const closer = event.target.closest('[data-close-dialog]');
    if (closer) closer.closest('dialog')?.close();
});

for (const dialog of document.querySelectorAll('dialog[data-open-on-load]')) {
    dialog.showModal();
}

for (const form of document.querySelectorAll('[data-event-editor]')) {
    const format = form.querySelector('[name="format"]');
    const feeType = form.querySelector('[name="fee_type"]');
    const requiresRegistration = form.querySelector('[type="checkbox"][name="requires_registration"]');
    const syncFields = () => {
        for (const section of form.querySelectorAll('[data-for-format]')) {
            const active = section.dataset.forFormat.split(' ').includes(format.value);
            section.hidden = !active;
            for (const input of section.querySelectorAll('input, select, textarea')) {
                input.disabled = !active;
                input.required = active && input.dataset.requiredWhenActive === 'true';
            }
        }
        for (const section of form.querySelectorAll('[data-paid-only]')) {
            const active = feeType.value === 'berbayar';
            section.hidden = !active;
            for (const input of section.querySelectorAll('input')) {
                input.disabled = !active;
                input.required = active;
            }
        }
        for (const section of form.querySelectorAll('[data-registration-only]')) {
            const active = requiresRegistration.checked;
            section.hidden = !active;
            for (const input of section.querySelectorAll('input')) {
                input.disabled = !active;
                input.required = active && input.dataset.requiredWhenActive === 'true';
            }
        }
    };
    form.addEventListener('change', syncFields);
    syncFields();
    const list = form.querySelector('[data-session-list]');
    const template = form.querySelector('template[data-session-template]');
    const addButton = form.querySelector('[data-add-session]');
    let nextIndex = Math.max(-1, ...Array.from(list.querySelectorAll('[data-session-row]'), (row) => Number(row.dataset.sessionIndex)).filter(Number.isFinite)) + 1;
    const syncAddButton = () => { addButton.disabled = list.querySelectorAll('[data-session-row]').length >= 30; };
    addButton.addEventListener('click', () => {
        if (addButton.disabled) return;
        list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
        syncAddButton();
    });
    list.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-remove-session]');
        if (remove) {
            remove.closest('[data-session-row]').remove();
            syncAddButton();
        }
    });
    syncAddButton();
}
