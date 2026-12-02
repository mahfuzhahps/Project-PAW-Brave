
document.addEventListener('DOMContentLoaded', () => {
    const profileButton = document.getElementById('profileMenuButton');
    const profileDropdown = document.getElementById('profileDropdown');

    const closeProfileDropdown = () => {
        if (!profileButton || !profileDropdown) return;

        profileDropdown.hidden = true;
        profileButton.setAttribute('aria-expanded', 'false');
    };

    if (profileButton && profileDropdown) {
        profileButton.addEventListener('click', (event) => {
            event.stopPropagation();

            const isOpen = profileButton.getAttribute('aria-expanded') === 'true';

            profileDropdown.hidden = isOpen;
            profileButton.setAttribute('aria-expanded', String(!isOpen));
        });

        document.addEventListener('click', (event) => {
            if (
                !profileDropdown.contains(event.target) &&
                !profileButton.contains(event.target)
            ) {
                closeProfileDropdown();
            }
        });
    }

    const dialogs = document.querySelectorAll('.account-dialog');

    const openDialog = (dialog) => {
        if (!dialog || typeof dialog.showModal !== 'function') return;

        if (!dialog.open) {
            dialog.showModal();
        }
    };

    const closeDialog = (dialog) => {
        if (dialog && dialog.open) {
            dialog.close();
        }
    };

    document.querySelectorAll('[data-dialog-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const dialogName = button.dataset.dialogOpen;
            const dialog = document.querySelector(
                `[data-dialog="${dialogName}"]`
            );

            openDialog(dialog);
        });
    });

    document.querySelectorAll('[data-dialog-close]').forEach((button) => {
        button.addEventListener('click', () => {
            closeDialog(button.closest('dialog'));
        });
    });

    dialogs.forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                closeDialog(dialog);
            }
        });
    });

    const autoOpenDialog = document.body.dataset.autoOpenDialog;

    if (autoOpenDialog) {
        const dialog = document.querySelector(
            `[data-dialog="${autoOpenDialog}"]`
        );

        openDialog(dialog);
    }

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(
                button.dataset.passwordToggle
            );

            if (!input) return;

            const openEye = button.querySelector('[data-eye-open]');
            const closedEye = button.querySelector('[data-eye-closed]');

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            if (openEye && closedEye) {
                if (isPassword) {
                    openEye.setAttribute('hidden', '');
                    closedEye.removeAttribute('hidden');
                } else {
                    openEye.removeAttribute('hidden');
                    closedEye.setAttribute('hidden', '');
                }
            }

            const label = isPassword
                ? 'Sembunyikan password'
                : 'Tampilkan password';

            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
        });
    });

    document.querySelectorAll('[data-required-message]').forEach((input) => {
        input.addEventListener('invalid', () => {
            input.setCustomValidity(input.dataset.requiredMessage);
        });

        input.addEventListener('input', () => {
            input.setCustomValidity('');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeProfileDropdown();
        }
    });
});
