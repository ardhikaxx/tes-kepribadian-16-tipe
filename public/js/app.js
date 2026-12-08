/* Global PetaDiri UI & SweetAlert2 Integration */
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }

    // Read Laravel Flash & Validation Payload
    const flashEl = document.getElementById('petadiri-flash-data');
    if (flashEl && window.Swal) {
        try {
            const payload = JSON.parse(flashEl.textContent || '{}');
            const toastOptions = {
                confirmButtonColor: '#285B45',
                background: '#FFFDF8',
                color: '#252C27',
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
            confirmButtonColor: '#285B45',
            cancelButtonColor: '#85877F',
            background: '#FFFDF8',
            color: '#252C27',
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
