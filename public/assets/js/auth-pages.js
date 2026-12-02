(() => {
    'use strict';

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function getInput(form, name) {
        return form.querySelector(`[name="${name}"]`);
    }

    function getErrorElement(form, name) {
        return form.querySelector(`[data-error-for="${name}"]`);
    }

    function showFieldError(form, name, message) {
        const input = getInput(form, name);
        const errorElement = getErrorElement(form, name);
        const hasError = Boolean(message);

        if (input) {
            input.classList.toggle('is-invalid', hasError);
            input.setAttribute('aria-invalid', String(hasError));
        }

        if (errorElement) {
            errorElement.textContent = message || '';
            errorElement.hidden = !hasError;
        }
    }

    function showSystemAlert(form, message) {
        const container = form.closest('.br-auth-content');
        const alert = container?.querySelector('[data-system-alert]');

        if (!alert) {
            return;
        }

        const paragraph = alert.querySelector('p');

        if (paragraph) {
            paragraph.textContent = message;
        }

        alert.hidden = false;
        alert.focus();
    }

    function clearSystemAlert(form) {
        const container = form.closest('.br-auth-content');
        const alert = container?.querySelector('[data-system-alert]');

        if (alert) {
            alert.hidden = true;
        }
    }

    function validateEmail(form) {
        const input = getInput(form, 'email');
        const value = input?.value.trim() || '';

        if (!value) {
            return 'Email wajib diisi.';
        }

        if (value.length > 255) {
            return 'Email maksimal 255 karakter.';
        }

        if (!emailPattern.test(value)) {
            return 'Masukkan alamat email dengan format yang benar.';
        }

        return '';
    }

    function validatePassword(form, isReset) {
        const input = getInput(form, 'password');
        const value = input?.value || '';

        if (!value) {
            return isReset ? 'Password baru wajib diisi.' : 'Password wajib diisi.';
        }

        if (isReset && value.length < 8) {
            return 'Password minimal 8 karakter.';
        }

        if (isReset && !/[a-zA-Z]/.test(value)) {
            return 'Password wajib mengandung minimal satu huruf.';
        }

        if (isReset && !/[0-9]/.test(value)) {
            return 'Password wajib mengandung minimal satu angka.';
        }

        return '';
    }

    function validateConfirmation(form) {
        const password = getInput(form, 'password')?.value || '';
        const confirmation = getInput(form, 'password_confirmation')?.value || '';

        if (!confirmation) {
            return 'Konfirmasi password wajib diisi.';
        }

        if (confirmation !== password) {
            return 'Konfirmasi password tidak sesuai.';
        }

        return '';
    }

    function validateField(form, name) {
        const type = form.dataset.authForm;
        let message = '';

        if (name === 'email') {
            message = validateEmail(form);
        }

        if (name === 'password') {
            message = validatePassword(form, type === 'reset');
        }

        if (name === 'password_confirmation') {
            message = validateConfirmation(form);
        }

        showFieldError(form, name, message);

        return !message;
    }

    function validateForm(form) {
        const type = form.dataset.authForm;
        const fields = type === 'reset'
            ? ['email', 'password', 'password_confirmation']
            : ['email'];

        if (type === 'login') {
            fields.push('password');
        }

        let firstInvalidInput = null;
        let isValid = true;

        fields.forEach((name) => {
            const fieldValid = validateField(form, name);

            if (!fieldValid) {
                isValid = false;

                if (!firstInvalidInput) {
                    firstInvalidInput = getInput(form, name);
                }
            }
        });

        if (firstInvalidInput) {
            firstInvalidInput.focus();
            firstInvalidInput.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        return isValid;
    }

    function setSubmitState(form, isLoading) {
        const button = form.querySelector('button[type="submit"]');
        const label = button?.querySelector('[data-submit-label]');
        const spinner = button?.querySelector('[data-submit-spinner]');

        if (!button) {
            return;
        }

        if (isLoading) {
            if (label) {
                label.dataset.originalText = label.textContent;
                label.textContent = 'Memproses...';
            }

            if (spinner) {
                spinner.hidden = false;
            }

            button.disabled = true;
            button.dataset.state = 'processing';
            button.setAttribute('aria-busy', 'true');
            return;
        }

        if (label && label.dataset.originalText) {
            label.textContent = label.dataset.originalText;
            delete label.dataset.originalText;
        }

        if (spinner) {
            spinner.hidden = true;
        }

        button.disabled = false;
        button.dataset.state = 'idle';
        button.setAttribute('aria-busy', 'false');
    }

    function showForgotSuccess(form, message) {
        const requestPanel = document.getElementById(form.dataset.requestPanel);
        const successPanel = document.getElementById(form.dataset.successPanel);

        if (!requestPanel || !successPanel) {
            showSystemAlert(form, message);
            return;
        }

        const messageElement = successPanel.querySelector('#forgot-sent-message');

        if (messageElement) {
            messageElement.textContent = message;
        }

        requestPanel.hidden = true;
        successPanel.hidden = false;
        successPanel.focus();
    }

    function displayServerErrors(form, errors) {
        let firstInvalidInput = null;

        Object.entries(errors).forEach(([name, messages]) => {
            const message = Array.isArray(messages) ? messages[0] : messages;

            if (getInput(form, name)) {
                showFieldError(form, name, message);

                if (!firstInvalidInput) {
                    firstInvalidInput = getInput(form, name);
                }
            }
        });

        if (firstInvalidInput) {
            firstInvalidInput.focus();
            firstInvalidInput.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    }

    async function submitAuthForm(form) {
        if (form.dataset.busy === 'true') {
            return;
        }

        if (!validateForm(form)) {
            return;
        }

        form.dataset.busy = 'true';

        clearSystemAlert(form);
        setSubmitState(form, true);

        try {
            const response = await fetch(form.action, {
                method: form.method.toUpperCase(),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: new FormData(form),
                credentials: 'same-origin'
            });

            const data = await response.json().catch(() => ({}));

            if (response.status === 422 && data.errors) {
                displayServerErrors(form, data.errors);

                if (data.message && !data.errors.email && !data.errors.password) {
                    showSystemAlert(form, data.message);
                }

                return;
            }

            if (response.status === 429) {
                showSystemAlert(
                    form,
                    data.message || 'Terlalu banyak percobaan. Silakan coba lagi beberapa saat.'
                );
                return;
            }

            if (response.status === 419) {
                showSystemAlert(
                    form,
                    'Sesi halaman telah berakhir. Muat ulang halaman dan coba lagi.'
                );
                return;
            }

            if (!response.ok || data.success === false) {
                showSystemAlert(
                    form,
                    data.message || 'Terjadi gangguan sistem. Silakan coba lagi.'
                );
                return;
            }

            if (form.dataset.authForm === 'forgot') {
                showForgotSuccess(
                    form,
                    data.message || 'Jika alamat email tersebut terdaftar, kami akan mengirimkan tautan reset password.'
                );
                return;
            }

            window.location.assign(data.redirect || '/');
        } catch (error) {
            showSystemAlert(
                form,
                'Tidak dapat terhubung ke server. Periksa koneksi internet dan coba lagi.'
            );
        } finally {
            form.dataset.busy = 'false';
            setSubmitState(form, false);
        }
    }

    document.querySelectorAll('[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitAuthForm(form);
        });

        form.querySelectorAll('input').forEach((input) => {
            if (input.name === 'token' || input.readOnly) {
                return;
            }

            input.addEventListener('blur', () => {
                if (input.name) {
                    validateField(form, input.name);
                }
            });

            input.addEventListener('input', () => {
                if (input.getAttribute('aria-invalid') === 'true') {
                    validateField(form, input.name);
                }

                if (input.name === 'password') {
                    const confirmation = getInput(form, 'password_confirmation');

                    if (confirmation && confirmation.getAttribute('aria-invalid') === 'true') {
                        validateField(form, 'password_confirmation');
                    }
                }
            });
        });
    });

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-password-toggle]');

        if (!button) {
            return;
        }

        const inputId = button.getAttribute('aria-controls');
        const input = document.getElementById(inputId);

        if (!input) {
            return;
        }

        const shouldShow = input.type === 'password';

        input.type = shouldShow ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(shouldShow));
        button.setAttribute(
            'aria-label',
            shouldShow ? 'Sembunyikan password' : 'Tampilkan password'
        );

        const eye = button.querySelector('[data-icon="eye"]');
        const eyeOff = button.querySelector('[data-icon="eye-off"]');

        if (eye) {
            eye.hidden = shouldShow;
        }

        if (eyeOff) {
            eyeOff.hidden = !shouldShow;
        }
    });
})();