/* Global TipeKamu UI & SweetAlert2 Integration */
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }

    // Password visibility toggle (eye / eye-off)
    document.addEventListener('click', function (event) {
        const toggleBtn = event.target.closest('[data-password-toggle]');
        if (!toggleBtn) {
            return;
        }

        const wrapper = toggleBtn.closest('.password-input-wrapper');
        if (!wrapper) {
            return;
        }

        const input = wrapper.querySelector('input');
        if (!input) {
            return;
        }

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        const showIcon = toggleBtn.querySelector('.password-icon-show');
        const hideIcon = toggleBtn.querySelector('.password-icon-hide');
        if (showIcon && hideIcon) {
            showIcon.classList.toggle('d-none', isHidden);
            hideIcon.classList.toggle('d-none', !isHidden);
        }

        const label = isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
        toggleBtn.setAttribute('aria-label', label);
        toggleBtn.setAttribute('title', label);
        toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    });

    // Reset visible password fields when a Bootstrap modal is closed
    document.addEventListener('hidden.bs.modal', function (event) {
        const modal = event.target;
        if (!(modal instanceof HTMLElement)) {
            return;
        }

        modal.querySelectorAll('.password-input-wrapper').forEach(function (wrapper) {
            const input = wrapper.querySelector('input');
            const toggleBtn = wrapper.querySelector('[data-password-toggle]');
            if (!input || !toggleBtn || input.type === 'password') {
                return;
            }

            input.type = 'password';
            const showIcon = toggleBtn.querySelector('.password-icon-show');
            const hideIcon = toggleBtn.querySelector('.password-icon-hide');
            if (showIcon && hideIcon) {
                showIcon.classList.remove('d-none');
                hideIcon.classList.add('d-none');
            }
            toggleBtn.setAttribute('aria-label', 'Tampilkan kata sandi');
            toggleBtn.setAttribute('title', 'Tampilkan kata sandi');
            toggleBtn.setAttribute('aria-pressed', 'false');
        });
    });

    // Read Laravel Flash & Validation Payload
    const flashEl = document.getElementById('tipekamu-flash-data');
    if (flashEl && window.Swal) {
        try {
            const payload = JSON.parse(flashEl.textContent || '{}');
            const toastOptions = {
                confirmButtonColor: '#6C4CF1',
                background: '#FFFFFF',
                color: '#1F1B3A',
                customClass: {
                    popup: 'rounded-4 border'
                }
            };

            if (payload.success) {
                Swal.fire({ ...toastOptions, icon: 'success', title: 'Berhasil', text: payload.success });
            } else if (payload.error) {
                Swal.fire({ ...toastOptions, icon: 'error', title: 'Terjadi Kendala', text: payload.error });
            } else if (payload.warning) {
                Swal.fire({ ...toastOptions, icon: 'warning', title: 'Perhatian', text: payload.warning });
            } else if (payload.info) {
                Swal.fire({ ...toastOptions, icon: 'info', title: 'Informasi', text: payload.info });
            } else if (Array.isArray(payload.validationErrors) && payload.validationErrors.length > 0) {
                Swal.fire({
                    ...toastOptions,
                    icon: 'error',
                    title: 'Periksa Kembali Isian Anda',
                    html: '<ul class="text-start small mb-0">' + payload.validationErrors.map(e => '<li>' + escapeHtml(e) + '</li>').join('') + '</ul>'
                });
            }
        } catch (err) {
            console.error('Flash parse error:', err);
        }
    }

    // SweetAlert2 confirmation interceptor for dangerous forms & logout
    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const confirmMessage = form.getAttribute('data-confirm');
        if (!confirmMessage) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();

        const title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
        const confirmBtn = form.getAttribute('data-confirm-button') || 'Ya, Lanjutkan';
        const iconType = form.getAttribute('data-confirm-icon') || 'warning';

        if (!window.Swal) {
            return;
        }

        Swal.fire({
            title: title,
            text: confirmMessage,
            icon: iconType,
            showCancelButton: true,
            confirmButtonText: confirmBtn,
            cancelButtonText: 'Batal',
            confirmButtonColor: '#6C4CF1',
            cancelButtonColor: '#4A4566',
            background: '#FFFFFF',
            color: '#1F1B3A',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    });
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
