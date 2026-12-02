(() => {
    'use strict';

    const form = document.getElementById('br-register-form');

    if (!form) {
        return;
    }

    const fieldNames = ['name', 'email', 'password', 'password_confirmation'];

    const fields = Object.fromEntries(
        fieldNames.map((fieldName) => [
            fieldName,
            document.getElementById(fieldName)
        ])
    );

    const errorElements = Object.fromEntries(
        fieldNames.map((fieldName) => [
            fieldName,
            document.getElementById(`${fieldName}-error`)
        ])
    );

    const alertElement = document.getElementById('register-alert');
    const submitButton = document.getElementById('register-submit-button');
    const submitLabel = document.getElementById('submit-button-label');
    const submitArrow = document.getElementById('submit-button-arrow');
    const submitSpinner = document.getElementById('submit-button-spinner');
    const processingMessage = document.getElementById('register-processing-message');
    const strengthRow = document.getElementById('password-strength');
    const strengthText = document.getElementById('password-strength-text');
    const successModal = document.getElementById('success-modal');
    const successDialog = document.getElementById('success-dialog');
    const successContinue = document.getElementById('success-continue');
    const page = document.querySelector('.br-register-page');

    const touchedFields = new Set();

    let requestInProgress = false;
    let registrationComplete = false;

    function showFieldError(fieldName, message) {
        const input = fields[fieldName];
        const errorElement = errorElements[fieldName];

        if (!input || !errorElement) {
            return;
        }

        const hasError = Boolean(message);

        errorElement.textContent = message || '';
        errorElement.hidden = !hasError;

        input.classList.toggle('is-invalid', hasError);
        input.setAttribute('aria-invalid', String(hasError));
    }

    function showSystemNotification(message) {
        if (!alertElement) {
            return;
        }

        const messageElement = alertElement.querySelector('p');

        if (messageElement) {
            messageElement.textContent = message;
        }

        alertElement.hidden = false;
        alertElement.focus();
    }

    function clearSystemNotification() {
        if (alertElement) {
            alertElement.hidden = true;
        }
    }

    function validateName() {
        const value = fields.name.value.trim();

        if (!value) {
            return 'Nama lengkap wajib diisi.';
        }

        if (value.length > 255) {
            return 'Nama lengkap maksimal 255 karakter.';
        }

        return '';
    }

    function validateEmail() {
        const value = fields.email.value.trim();

        if (!value) {
            return 'Email wajib diisi.';
        }

        if (value.length > 255) {
            return 'Email maksimal 255 karakter.';
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (!emailPattern.test(value)) {
            return 'Masukkan alamat email dengan format yang benar.';
        }

        return '';
    }

    function validatePassword() {
        const value = fields.password.value;

        if (!value) {
            return 'Password wajib diisi.';
        }

        if (value.length < 8) {
            return 'Password minimal 8 karakter.';
        }

        if (!/[a-zA-Z]/.test(value)) {
            return 'Password wajib mengandung minimal satu huruf.';
        }

        if (!/[0-9]/.test(value)) {
            return 'Password wajib mengandung minimal satu angka.';
        }

        return '';
    }

    function validatePasswordConfirmation() {
        const value = fields.password_confirmation.value;

        if (!value) {
            return 'Konfirmasi password wajib diisi.';
        }

        if (value !== fields.password.value) {
            return 'Konfirmasi password tidak sesuai.';
        }

        return '';
    }

    const validators = {
        name: validateName,
        email: validateEmail,
        password: validatePassword,
        password_confirmation: validatePasswordConfirmation
    };

    function validateField(fieldName) {
        const validator = validators[fieldName];

        if (!validator) {
            return true;
        }

        const message = validator();

        showFieldError(fieldName, message);

        return !message;
    }

    function validateAllFields() {
        let firstInvalidField = null;
        let isValid = true;

        fieldNames.forEach((fieldName) => {
            touchedFields.add(fieldName);

            if (!validateField(fieldName)) {
                isValid = false;

                if (!firstInvalidField) {
                    firstInvalidField = fields[fieldName];
                }
            }
        });

        if (firstInvalidField) {
            firstInvalidField.focus();
            firstInvalidField.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        return isValid;
    }

    function calculatePasswordStrength(password) {
        if (!password) {
            return 0;
        }

        let score = 0;

        if (password.length >= 8) {
            score += 1;
        }

        if (/[a-zA-Z]/.test(password)) {
            score += 1;
        }

        if (/[0-9]/.test(password)) {
            score += 1;
        }

        if (
            password.length >= 12 ||
            /[^a-zA-Z0-9]/.test(password)
        ) {
            score += 1;
        }

        return Math.min(score, 4);
    }

    function updatePasswordStrength() {
        if (!strengthRow || !strengthText) {
            return;
        }

        const password = fields.password.value;
        const level = calculatePasswordStrength(password);

        const labels = [
            'Belum diisi',
            'Lemah',
            'Perlu diperkuat',
            'Cukup',
            'Kuat'
        ];

        strengthRow.dataset.level = String(level);
        strengthRow.setAttribute('aria-valuenow', String(level));
        strengthRow.setAttribute('aria-valuetext', labels[level]);

        strengthText.textContent = password
            ? labels[level]
            : 'Minimal 8 karakter';
    }

    function setSubmitState(state) {
        const isProcessing = state === 'processing';
        const isComplete = state === 'complete';

        submitButton.disabled = isProcessing || isComplete;
        submitButton.dataset.state = state;

        submitButton.setAttribute(
            'aria-busy',
            String(isProcessing)
        );

        submitLabel.textContent = isProcessing
            ? 'Memproses...'
            : isComplete
                ? 'Registrasi berhasil'
                : 'Buat Akun';

        submitSpinner.hidden = !isProcessing;
        submitArrow.hidden = isProcessing || isComplete;
        processingMessage.hidden = !isProcessing;
    }

    function handlePasswordToggle(button) {
        const targetId = button.getAttribute('aria-controls');
        const input = document.getElementById(targetId);

        if (!input) {
            return;
        }

        const shouldShowPassword = input.type === 'password';

        input.type = shouldShowPassword ? 'text' : 'password';

        button.setAttribute(
            'aria-pressed',
            String(shouldShowPassword)
        );

        button.setAttribute(
            'aria-label',
            shouldShowPassword
                ? 'Sembunyikan password'
                : 'Tampilkan password'
        );

        const eyeIcon = button.querySelector('[data-icon="eye"]');
        const eyeOffIcon = button.querySelector('[data-icon="eye-off"]');

        if (eyeIcon && eyeOffIcon) {
            eyeIcon.hidden = shouldShowPassword;
            eyeOffIcon.hidden = !shouldShowPassword;
        }
    }

    function getFocusableElements() {
        if (!successDialog) {
            return [];
        }

        return Array.from(
            successDialog.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )
        ).filter((element) => {
            return (
                !element.hidden &&
                element.getAttribute('aria-hidden') !== 'true'
            );
        });
    }

    function handleSuccessModalKeydown(event) {
        if (successModal.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusableElements = getFocusableElements();

        if (focusableElements.length === 0) {
            event.preventDefault();
            successDialog.focus();
            return;
        }

        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (
            event.shiftKey &&
            document.activeElement === firstElement
        ) {
            event.preventDefault();
            lastElement.focus();
        } else if (
            !event.shiftKey &&
            document.activeElement === lastElement
        ) {
            event.preventDefault();
            firstElement.focus();
        }
    }

    function openSuccessModal() {
        if (
            !successModal ||
            !successDialog ||
            !successContinue
        ) {
            window.location.assign('/');
            return;
        }

        successModal.hidden = false;

        if (page) {
            page.inert = true;
            page.setAttribute('aria-hidden', 'true');
        }

        document.body.classList.add('br-modal-open');

        document.addEventListener(
            'keydown',
            handleSuccessModalKeydown
        );

        successContinue.focus();
    }

    function handleServerValidationErrors(errors) {
        let firstInvalidField = null;
        let firstMessage = '';

        fieldNames.forEach((fieldName) => {
            const messages = errors[fieldName];

            if (
                Array.isArray(messages) &&
                messages.length > 0
            ) {
                const message = messages[0];

                showFieldError(fieldName, message);
                touchedFields.add(fieldName);

                if (!firstInvalidField) {
                    firstInvalidField = fields[fieldName];
                    firstMessage = message;
                }
            } else {
                showFieldError(fieldName, '');
            }
        });

        showSystemNotification(
            firstMessage ||
            'Periksa kembali data yang kamu masukkan.'
        );

        if (firstInvalidField) {
            firstInvalidField.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    }

    Object.values(fields).forEach((input) => {
        if (!input) {
            return;
        }

        input.addEventListener('input', () => {
            clearSystemNotification();

            const fieldName = input.name;

            if (touchedFields.has(fieldName)) {
                validateField(fieldName);
            }

            if (fieldName === 'password') {
                updatePasswordStrength();

                if (touchedFields.has('password_confirmation')) {
                    validateField('password_confirmation');
                }
            }
        });

        input.addEventListener('blur', () => {
            touchedFields.add(input.name);
            validateField(input.name);
        });
    });

    document.querySelectorAll('.br-password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            handlePasswordToggle(button);
        });
    });

    updatePasswordStrength();

    fieldNames.forEach((fieldName) => {
        const errorElement = errorElements[fieldName];

        if (errorElement && !errorElement.hidden) {
            touchedFields.add(fieldName);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (requestInProgress || registrationComplete) {
            return;
        }

        clearSystemNotification();

        if (!validateAllFields()) {
            showSystemNotification(
                'Periksa kembali data yang masih belum sesuai.'
            );
            return;
        }

        requestInProgress = true;
        setSubmitState('processing');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const responseData = await response.json().catch(() => ({}));

            if (response.status === 422) {
                handleServerValidationErrors(
                    responseData.errors || {}
                );

                setSubmitState('idle');
                return;
            }

            if (response.status === 419) {
                showSystemNotification(
                    'Sesi formulir telah berakhir. Muat ulang halaman dan coba kembali.'
                );

                setSubmitState('idle');
                return;
            }

            if (
                !response.ok ||
                responseData.success !== true
            ) {
                showSystemNotification(
                    responseData.message ||
                    'Registrasi belum berhasil. Silakan coba kembali.'
                );

                setSubmitState('idle');
                return;
            }

            registrationComplete = true;

            setSubmitState('complete');
            openSuccessModal();
        } catch (error) {
            showSystemNotification(
                'Tidak dapat terhubung ke server. Periksa koneksi internet dan coba kembali.'
            );

            setSubmitState('idle');
        } finally {
            requestInProgress = false;
        }
    });
})();