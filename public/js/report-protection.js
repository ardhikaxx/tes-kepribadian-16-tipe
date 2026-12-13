/* 22-Section Report Protection: Anti-Copy, Anti-Block, Anti-Screenshot & Anti-Sharescreen */
(function () {
    'use strict';

    function initReportProtection() {
        const root = document.querySelector('[data-report-protection="active"]');
        if (!root) {
            return;
        }

        document.body.classList.add('tk-report-protected');

        const shieldEl = document.getElementById('reportPrivacyShield');
        const shieldTitleEl = document.getElementById('reportShieldTitle');
        const shieldMessageEl = document.getElementById('reportShieldMessage');
        const shieldTimerBoxEl = document.getElementById('reportShieldTimerBox');
        const shieldCountdownEl = document.getElementById('reportShieldCountdown');

        const DEFAULT_SHIELD_TITLE = 'Tampilan Laporan Disembunyikan';
        const DEFAULT_SHIELD_MESSAGE = 'Halaman laporan 22 bagian dilindungi dari tangkapan layar, berbagi layar, pemblokan, dan penyalinan teks.';

        let violationCount = 0;
        let isWarningActive = false;
        let warningCooldownUntil = 0;
        let lastSelectInteractionAt = 0;
        let suppressBlurUntil = 0;
        let isNavigatingAway = false;
        let suspectedScreenshotAt = 0;
        let pendingBlurReason = null;
        let activeCountdownInterval = null;
        let activeFallbackTimeout = null;

        const initialDpr = window.devicePixelRatio || 1;
        const initialWidthDelta = Math.max(0, window.outerWidth - window.innerWidth);
        const initialHeightDelta = Math.max(0, window.outerHeight - window.innerHeight);

        const WARNING_DETAILS = {
            copy: {
                title: 'Dilarang Menyalin Laporan',
                message: 'Materi laporan kepribadian 22 bagian dilindungi dan tidak dapat disalin (copy/cut).'
            },
            block: {
                title: 'Seleksi Teks Dinonaktifkan',
                message: 'Anda tidak diperbolehkan memblok atau memilih teks pada halaman laporan ini.'
            },
            contextmenu: {
                title: 'Klik Kanan Dinonaktifkan',
                message: 'Menu klik kanan dinonaktifkan pada halaman laporan kepribadian untuk menjaga kerahasiaan konten.'
            },
            drag: {
                title: 'Seret Konten Diblokir',
                message: 'Menyeret teks atau gambar keluar dari halaman laporan ini tidak diperbolehkan.'
            },
            screenshot: {
                title: 'Tangkapan Layar (Screenshot) Diblokir',
                message: 'Halaman laporan kepribadian ini tidak diperbolehkan untuk di-screenshot. Silakan unduh versi PDF resmi jika ingin menyimpan dokumen.'
            },
            sharescreen: {
                title: 'Berbagi Layar (Share Screen) Diblokir',
                message: 'Aktivitas berbagi layar atau perpindahan jendela terdeteksi. Konten laporan disembunyikan untuk mencegah perekaman atau share screen.'
            },
            print: {
                title: 'Cetak Halaman Diblokir',
                message: 'Fitur cetak browser dinonaktifkan. Gunakan tombol Unduh Laporan PDF resmi pada halaman ini.'
            },
            save: {
                title: 'Simpan Halaman Diblokir',
                message: 'Menyimpan halaman web laporan secara langsung tidak diperbolehkan.'
            },
            devtools: {
                title: 'Inspeksi Halaman Dinonaktifkan',
                message: 'Akses Developer Tools atau kode sumber dinonaktifkan pada halaman laporan ini.'
            }
        };

        function clearSelectionSafe() {
            try {
                const selection = window.getSelection ? window.getSelection() : null;
                if (selection && selection.rangeCount > 0) {
                    selection.removeAllRanges();
                }
            } catch (_) {
                // Ignore selection API errors
            }
        }

        function isEditableOrSelectTarget(target) {
            if (!target || !(target instanceof Element)) {
                return false;
            }
            const tag = target.tagName;
            return tag === 'SELECT' || tag === 'OPTION' || tag === 'INPUT' || tag === 'TEXTAREA';
        }

        function engageShield(title, message) {
            document.body.classList.add('tk-report-obscured');
            if (shieldTitleEl && title) {
                shieldTitleEl.textContent = title;
            }
            if (shieldMessageEl && message) {
                shieldMessageEl.textContent = message;
            }
        }

        function releaseShieldIfSafe() {
            if (isWarningActive) {
                return;
            }
            if (document.hidden || !document.hasFocus()) {
                return;
            }
            document.body.classList.remove('tk-report-obscured');
            if (shieldTitleEl) {
                shieldTitleEl.textContent = DEFAULT_SHIELD_TITLE;
            }
            if (shieldMessageEl) {
                shieldMessageEl.textContent = DEFAULT_SHIELD_MESSAGE;
            }
            if (shieldTimerBoxEl) {
                shieldTimerBoxEl.classList.add('d-none');
            }
        }

        function computeDelaySeconds() {
            if (violationCount <= 1) {
                return 5;
            }
            if (violationCount === 2) {
                return 8;
            }
            return 10;
        }

        function clearTimers() {
            if (activeCountdownInterval !== null) {
                window.clearInterval(activeCountdownInterval);
                activeCountdownInterval = null;
            }
            if (activeFallbackTimeout !== null) {
                window.clearTimeout(activeFallbackTimeout);
                activeFallbackTimeout = null;
            }
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function triggerDelayedWarning(reason) {
            const now = Date.now();
            if (isWarningActive || now < warningCooldownUntil) {
                return;
            }

            const detail = WARNING_DETAILS[reason] || WARNING_DETAILS.screenshot;
            violationCount += 1;
            const delaySeconds = computeDelaySeconds();
            const delayMs = delaySeconds * 1000;

            isWarningActive = true;
            clearSelectionSafe();
            engageShield(detail.title, detail.message);

            if (typeof window.Swal === 'undefined') {
                // Fallback countdown inside the Privacy Shield when SweetAlert2 CDN is unavailable
                if (shieldTimerBoxEl && shieldCountdownEl) {
                    shieldTimerBoxEl.classList.remove('d-none');
                    let remaining = delaySeconds;
                    shieldCountdownEl.textContent = String(remaining);

                    clearTimers();
                    const endTime = Date.now() + delayMs;
                    activeCountdownInterval = window.setInterval(function () {
                        remaining = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));
                        shieldCountdownEl.textContent = String(remaining);
                    }, 200);

                    activeFallbackTimeout = window.setTimeout(function () {
                        clearTimers();
                        isWarningActive = false;
                        warningCooldownUntil = Date.now() + 400;
                        releaseShieldIfSafe();
                    }, delayMs);
                }
                return;
            }

            const attemptNote = violationCount > 1
                ? '<div class="small mt-2 fw-semibold" style="color: var(--coral-dark);">Percobaan pelanggaran ke-' + violationCount + ' terdeteksi (durasi tunggu bertambah).</div>'
                : '';

            const htmlBody = ''
                + '<p class="mb-2" style="color: var(--ink-soft); font-size: 0.95rem;">' + escapeHtml(detail.message) + '</p>'
                + '<div class="tk-swal-delay-box">'
                + '  <div>Peringatan keamanan aktif. Anda dapat melanjutkan membaca dalam:</div>'
                + '  <div class="tk-swal-timer-pill"><span id="tkSwalCountdown">' + delaySeconds + '</span>&nbsp;detik</div>'
                +    attemptNote
                + '</div>';

            window.Swal.fire({
                icon: 'warning',
                title: detail.title,
                html: htmlBody,
                timer: delayMs,
                timerProgressBar: true,
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                showConfirmButton: true,
                confirmButtonText: 'Tunggu ' + delaySeconds + ' detik...',
                confirmButtonColor: '#6C4CF1',
                background: '#FFFFFF',
                color: '#1F1B3A',
                customClass: {
                    popup: 'rounded-4 border',
                    timerProgressBar: 'tk-swal-report-progress'
                },
                didOpen: function () {
                    const confirmBtn = window.Swal.getConfirmButton();
                    const countdownEl = document.getElementById('tkSwalCountdown');
                    if (confirmBtn) {
                        confirmBtn.disabled = true;
                    }

                    const endTime = Date.now() + delayMs;
                    clearTimers();
                    activeCountdownInterval = window.setInterval(function () {
                        const remaining = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));
                        if (countdownEl) {
                            countdownEl.textContent = String(remaining);
                        }
                        if (confirmBtn) {
                            confirmBtn.textContent = remaining > 0
                                ? 'Tunggu ' + remaining + ' detik...'
                                : 'Melanjutkan...';
                        }
                    }, 200);
                },
                willClose: function () {
                    clearTimers();
                },
                didClose: function () {
                    clearTimers();
                    isWarningActive = false;
                    warningCooldownUntil = Date.now() + 450;
                    clearSelectionSafe();
                    releaseShieldIfSafe();
                }
            });
        }

        function shouldSuppressBlur() {
            if (isNavigatingAway || Date.now() < suppressBlurUntil) {
                return true;
            }
            if (Date.now() - lastSelectInteractionAt < 700) {
                return true;
            }
            const active = document.activeElement;
            if (active && active.tagName === 'SELECT') {
                return true;
            }
            return false;
        }

        // Track legitimate navigation / download clicks so PDF or Story downloads do not trigger false alerts
        document.addEventListener('click', function (event) {
            const selectEl = event.target.closest('select');
            if (selectEl) {
                lastSelectInteractionAt = Date.now();
                return;
            }

            const link = event.target.closest('a[href]');
            if (link) {
                const href = link.getAttribute('href') || '';
                if (href.indexOf('/pdf') !== -1 || href.indexOf('/story') !== -1 || link.hasAttribute('download') || link.target === '_blank') {
                    suppressBlurUntil = Date.now() + 5000;
                    return;
                }
                if (href !== '' && !href.startsWith('#')) {
                    isNavigatingAway = true;
                    suppressBlurUntil = Date.now() + 4000;
                }
            }
        }, true);

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (form instanceof HTMLFormElement && form.hasAttribute('data-confirm') && form.dataset.confirmed !== 'true') {
                return;
            }
            isNavigatingAway = true;
            suppressBlurUntil = Date.now() + 4000;
        }, true);

        window.addEventListener('beforeunload', function () {
            isNavigatingAway = true;
        });

        // 1. Block text selection (block teks) — handles selectstart, drag-to-block, and double-click
        let dragStartPoint = null;

        document.addEventListener('selectstart', function (event) {
            if (isEditableOrSelectTarget(event.target)) {
                return;
            }
            event.preventDefault();
            clearSelectionSafe();
            triggerDelayedWarning('block');
        }, true);

        document.addEventListener('mousedown', function (event) {
            if (event.button !== 0 || isEditableOrSelectTarget(event.target)) {
                dragStartPoint = null;
                return;
            }
            const targetEl = event.target instanceof Element ? event.target : null;
            if (!targetEl || targetEl.closest('a, button, select, input, textarea, .swal2-container')) {
                dragStartPoint = null;
                return;
            }
            if (targetEl.closest('.tk-report-protected-zone')) {
                dragStartPoint = { x: event.clientX, y: event.clientY };
            } else {
                dragStartPoint = null;
            }
        }, true);

        document.addEventListener('mousemove', function (event) {
            if (!dragStartPoint || (event.buttons & 1) !== 1) {
                return;
            }
            const distance = Math.hypot(event.clientX - dragStartPoint.x, event.clientY - dragStartPoint.y);
            if (distance > 22) {
                dragStartPoint = null;
                clearSelectionSafe();
                triggerDelayedWarning('block');
            }
        }, true);

        document.addEventListener('dblclick', function (event) {
            const targetEl = event.target instanceof Element ? event.target : null;
            if (!targetEl || isEditableOrSelectTarget(targetEl) || targetEl.closest('a, button, select, input, textarea, .swal2-container')) {
                return;
            }
            if (targetEl.closest('#reportReader')) {
                clearSelectionSafe();
                triggerDelayedWarning('block');
            }
        }, true);

        document.addEventListener('mouseup', function (event) {
            dragStartPoint = null;
            if (isEditableOrSelectTarget(event.target)) {
                return;
            }
            const selection = window.getSelection ? window.getSelection() : null;
            if (selection && selection.toString().trim().length > 0) {
                clearSelectionSafe();
                triggerDelayedWarning('block');
            }
        }, true);

        // 2. Block copy & cut
        ['copy', 'cut'].forEach(function (evtName) {
            document.addEventListener(evtName, function (event) {
                event.preventDefault();
                if (event.clipboardData && typeof event.clipboardData.setData === 'function') {
                    try {
                        event.clipboardData.setData('text/plain', '');
                    } catch (_) {
                        // Ignore clipboard write restrictions
                    }
                }
                clearSelectionSafe();
                triggerDelayedWarning('copy');
            }, true);
        });

        // 3. Block context menu (right-click) & drag
        document.addEventListener('contextmenu', function (event) {
            event.preventDefault();
            triggerDelayedWarning('contextmenu');
        }, true);

        document.addEventListener('dragstart', function (event) {
            event.preventDefault();
            triggerDelayedWarning('drag');
        }, true);

        // 4. Block screenshot, print, save, copy, select-all, and DevTools shortcuts
        function handleKeyboardProtection(event) {
            const key = (event.key || '').toLowerCase();
            const code = event.code || '';
            const keyCode = event.keyCode || event.which || 0;
            const isMod = event.ctrlKey || event.metaKey;

            // PrintScreen key (keydown & keyup)
            if (key === 'printscreen' || code === 'PrintScreen' || keyCode === 44) {
                event.preventDefault();
                suspectedScreenshotAt = Date.now();
                engageShield(WARNING_DETAILS.screenshot.title, WARNING_DETAILS.screenshot.message);
                if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                    navigator.clipboard.writeText('').catch(function () {});
                }
                triggerDelayedWarning('screenshot');
                return;
            }

            // Windows Snipping Tool (Win+Shift+S) or macOS Screenshot (Cmd+Shift+3/4/5/6)
            if (event.metaKey && event.shiftKey) {
                suspectedScreenshotAt = Date.now();
                engageShield(WARNING_DETAILS.screenshot.title, WARNING_DETAILS.screenshot.message);
                if (['s', '3', '4', '5', '6'].includes(key)) {
                    event.preventDefault();
                    triggerDelayedWarning('screenshot');
                }
                return;
            }

            if (event.type !== 'keydown') {
                return;
            }

            // Copy / Cut / Select All / Print / Save / View Source
            if (isMod && !event.shiftKey && !event.altKey) {
                if (key === 'c' || key === 'x') {
                    event.preventDefault();
                    clearSelectionSafe();
                    triggerDelayedWarning('copy');
                    return;
                }
                if (key === 'a') {
                    event.preventDefault();
                    clearSelectionSafe();
                    triggerDelayedWarning('block');
                    return;
                }
                if (key === 'p') {
                    event.preventDefault();
                    triggerDelayedWarning('print');
                    return;
                }
                if (key === 's') {
                    event.preventDefault();
                    triggerDelayedWarning('save');
                    return;
                }
                if (key === 'u') {
                    event.preventDefault();
                    triggerDelayedWarning('devtools');
                    return;
                }
            }

            // DevTools shortcuts (F12, Ctrl/Cmd+Shift+I/J/C/K, Cmd+Opt+I/J/C)
            if (key === 'f12' || keyCode === 123) {
                event.preventDefault();
                triggerDelayedWarning('devtools');
                return;
            }

            if ((event.ctrlKey || event.metaKey) && (event.shiftKey || event.altKey) && ['i', 'j', 'c', 'k'].includes(key)) {
                event.preventDefault();
                triggerDelayedWarning('devtools');
            }
        }

        window.addEventListener('keydown', handleKeyboardProtection, true);
        window.addEventListener('keyup', handleKeyboardProtection, true);

        // 5. Block Print Event (Ctrl+P or Browser Menu Print)
        window.addEventListener('beforeprint', function () {
            engageShield(WARNING_DETAILS.print.title, WARNING_DETAILS.print.message);
        });

        window.addEventListener('afterprint', function () {
            triggerDelayedWarning('print');
        });

        // 6. Block Browser Screen Sharing APIs (getDisplayMedia / desktop userMedia / PresentationRequest)
        if (navigator.mediaDevices && typeof navigator.mediaDevices === 'object') {
            if (typeof navigator.mediaDevices.getDisplayMedia === 'function') {
                try {
                    Object.defineProperty(navigator.mediaDevices, 'getDisplayMedia', {
                        configurable: true,
                        value: function () {
                            triggerDelayedWarning('sharescreen');
                            return Promise.reject(new DOMException('Screen sharing dinonaktifkan pada halaman laporan ini.', 'NotAllowedError'));
                        }
                    });
                } catch (_) {
                    navigator.mediaDevices.getDisplayMedia = function () {
                        triggerDelayedWarning('sharescreen');
                        return Promise.reject(new DOMException('Screen sharing dinonaktifkan pada halaman laporan ini.', 'NotAllowedError'));
                    };
                }
            }

            if (typeof navigator.mediaDevices.getUserMedia === 'function') {
                const originalGetUserMedia = navigator.mediaDevices.getUserMedia.bind(navigator.mediaDevices);
                try {
                    Object.defineProperty(navigator.mediaDevices, 'getUserMedia', {
                        configurable: true,
                        value: function (constraints) {
                            const serialized = JSON.stringify(constraints || {});
                            if (/desktop|screen|displaySurface/i.test(serialized)) {
                                triggerDelayedWarning('sharescreen');
                                return Promise.reject(new DOMException('Screen sharing dinonaktifkan pada halaman laporan ini.', 'NotAllowedError'));
                            }
                            return originalGetUserMedia(constraints);
                        }
                    });
                } catch (_) {
                    // Ignore read-only mediaDevices properties in strict browsers
                }
            }
        }

        if (typeof window.PresentationRequest === 'function') {
            try {
                window.PresentationRequest = function () {
                    triggerDelayedWarning('sharescreen');
                    throw new DOMException('Presentation / screen casting dinonaktifkan pada halaman laporan ini.', 'NotAllowedError');
                };
            } catch (_) {
                // Ignore if non-configurable
            }
        }

        // 7. Obscure immediately on window blur / tab hidden (anti-Snipping Tool & external share screen)
        function handleFocusLoss() {
            if (shouldSuppressBlur()) {
                return;
            }

            const isRecentScreenshotCombo = Date.now() - suspectedScreenshotAt < 3500;
            const reason = isRecentScreenshotCombo ? 'screenshot' : 'sharescreen';
            const detail = WARNING_DETAILS[reason];

            pendingBlurReason = reason;
            engageShield(detail.title, detail.message);
        }

        function handleFocusReturn() {
            if (document.hidden) {
                return;
            }

            const reasonToWarn = pendingBlurReason;
            pendingBlurReason = null;

            if (reasonToWarn && !isWarningActive && Date.now() >= warningCooldownUntil) {
                triggerDelayedWarning(reasonToWarn);
                return;
            }

            releaseShieldIfSafe();
        }

        window.addEventListener('blur', handleFocusLoss);
        window.addEventListener('focus', handleFocusReturn);
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                handleFocusLoss();
            } else {
                handleFocusReturn();
            }
        });

        // 8. Detect docked DevTools opened via browser menu
        window.addEventListener('resize', function () {
            if (isNavigatingAway || isWarningActive) {
                return;
            }
            const currentDpr = window.devicePixelRatio || 1;
            if (Math.abs(currentDpr - initialDpr) > 0.05) {
                return;
            }
            const widthDelta = window.outerWidth - window.innerWidth;
            const heightDelta = window.outerHeight - window.innerHeight;
            if ((widthDelta - initialWidthDelta) > 220 || (heightDelta - initialHeightDelta) > 220) {
                triggerDelayedWarning('devtools');
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReportProtection);
    } else {
        initReportProtection();
    }
})();
