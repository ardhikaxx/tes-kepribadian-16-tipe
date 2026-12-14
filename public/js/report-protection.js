/* 30-Section Report Silent Protection: Anti-Copy, Anti-Block, Anti-Screenshot & Anti-Sharescreen (no alerts/modals) */
(function () {
    'use strict';

    function initReportProtection() {
        const root = document.querySelector('[data-report-protection="active"]');
        if (!root) {
            return;
        }

        document.body.classList.add('tk-report-protected');

        let lastSelectInteractionAt = 0;
        let suppressBlurUntil = 0;
        let isNavigatingAway = false;
        let temporaryShieldUntil = 0;
        let temporaryShieldTimeout = null;
        let isDevtoolsDocked = false;

        const initialDpr = window.devicePixelRatio || 1;
        const initialWidthDelta = Math.max(0, window.outerWidth - window.innerWidth);
        const initialHeightDelta = Math.max(0, window.outerHeight - window.innerHeight);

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

        function engageShield() {
            clearSelectionSafe();
            document.body.classList.add('tk-report-obscured');
        }

        function releaseShieldIfSafe() {
            if (document.hidden || !document.hasFocus()) {
                return;
            }
            if (Date.now() < temporaryShieldUntil || isDevtoolsDocked) {
                return;
            }
            document.body.classList.remove('tk-report-obscured');
        }

        function engageShieldBriefly(durationMs) {
            const ms = Math.max(400, durationMs || 1200);
            temporaryShieldUntil = Math.max(temporaryShieldUntil, Date.now() + ms);
            engageShield();

            if (temporaryShieldTimeout !== null) {
                window.clearTimeout(temporaryShieldTimeout);
            }

            temporaryShieldTimeout = window.setTimeout(function () {
                temporaryShieldTimeout = null;
                releaseShieldIfSafe();
            }, ms + 30);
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

        // Track legitimate navigation / download clicks so PDF or Story downloads do not obscure the page
        document.addEventListener('click', function (event) {
            const selectEl = event.target instanceof Element ? event.target.closest('select') : null;
            if (selectEl) {
                lastSelectInteractionAt = Date.now();
                return;
            }

            const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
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

        // 1. Silently block text selection (selectstart, drag-to-block, dblclick, mouseup)
        let dragStartPoint = null;

        document.addEventListener('selectstart', function (event) {
            if (isEditableOrSelectTarget(event.target)) {
                return;
            }
            event.preventDefault();
            clearSelectionSafe();
        }, true);

        document.addEventListener('mousedown', function (event) {
            if (event.button !== 0 || isEditableOrSelectTarget(event.target)) {
                dragStartPoint = null;
                return;
            }
            const targetEl = event.target instanceof Element ? event.target : null;
            if (!targetEl || targetEl.closest('a, button, select, input, textarea')) {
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
            if (distance > 16) {
                dragStartPoint = null;
                clearSelectionSafe();
            }
        }, true);

        document.addEventListener('dblclick', function (event) {
            const targetEl = event.target instanceof Element ? event.target : null;
            if (!targetEl || isEditableOrSelectTarget(targetEl) || targetEl.closest('a, button, select, input, textarea')) {
                return;
            }
            if (targetEl.closest('.tk-report-protected-zone')) {
                event.preventDefault();
                clearSelectionSafe();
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
            }
        }, true);

        // 2. Silently block copy & cut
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
            }, true);
        });

        // 3. Silently block context menu (right-click) & drag
        document.addEventListener('contextmenu', function (event) {
            event.preventDefault();
        }, true);

        document.addEventListener('dragstart', function (event) {
            event.preventDefault();
        }, true);

        // 4. Silently block screenshot, print, save, copy, select-all, and DevTools shortcuts
        function handleKeyboardProtection(event) {
            const key = (event.key || '').toLowerCase();
            const code = event.code || '';
            const keyCode = event.keyCode || event.which || 0;
            const isMod = event.ctrlKey || event.metaKey;

            // PrintScreen key (keydown & keyup)
            if (key === 'printscreen' || code === 'PrintScreen' || keyCode === 44) {
                event.preventDefault();
                engageShieldBriefly(1200);
                if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                    navigator.clipboard.writeText('').catch(function () {});
                }
                return;
            }

            // Windows Snipping Tool (Win+Shift+S) or macOS Screenshot (Cmd+Shift+3/4/5/6)
            if (event.metaKey && event.shiftKey) {
                if (['s', '3', '4', '5', '6'].includes(key)) {
                    event.preventDefault();
                }
                engageShieldBriefly(1500);
                return;
            }

            if (event.type !== 'keydown') {
                return;
            }

            // Copy / Cut / Select All / Print / Save / View Source
            if (isMod && !event.shiftKey && !event.altKey) {
                if (key === 'c' || key === 'x' || key === 'a') {
                    event.preventDefault();
                    clearSelectionSafe();
                    return;
                }
                if (key === 'p') {
                    event.preventDefault();
                    engageShieldBriefly(1200);
                    return;
                }
                if (key === 's' || key === 'u') {
                    event.preventDefault();
                    return;
                }
            }

            // DevTools shortcuts (F12, Ctrl/Cmd+Shift+I/J/C/K, Cmd+Opt+I/J/C)
            if (key === 'f12' || keyCode === 123) {
                event.preventDefault();
                return;
            }

            if ((event.ctrlKey || event.metaKey) && (event.shiftKey || event.altKey) && ['i', 'j', 'c', 'k'].includes(key)) {
                event.preventDefault();
            }
        }

        window.addEventListener('keydown', handleKeyboardProtection, true);
        window.addEventListener('keyup', handleKeyboardProtection, true);

        // 5. Silently block Print Event (Ctrl+P or Browser Menu Print)
        window.addEventListener('beforeprint', function () {
            engageShield();
        });

        window.addEventListener('afterprint', function () {
            releaseShieldIfSafe();
        });

        // 6. Silently block Browser Screen Sharing APIs (getDisplayMedia / desktop userMedia / PresentationRequest)
        if (navigator.mediaDevices && typeof navigator.mediaDevices === 'object') {
            if (typeof navigator.mediaDevices.getDisplayMedia === 'function') {
                try {
                    Object.defineProperty(navigator.mediaDevices, 'getDisplayMedia', {
                        configurable: true,
                        value: function () {
                            engageShieldBriefly(1500);
                            return Promise.reject(new DOMException('', 'NotAllowedError'));
                        }
                    });
                } catch (_) {
                    navigator.mediaDevices.getDisplayMedia = function () {
                        engageShieldBriefly(1500);
                        return Promise.reject(new DOMException('', 'NotAllowedError'));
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
                                engageShieldBriefly(1500);
                                return Promise.reject(new DOMException('', 'NotAllowedError'));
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
                    engageShieldBriefly(1500);
                    throw new DOMException('', 'NotAllowedError');
                };
            } catch (_) {
                // Ignore if non-configurable
            }
        }

        // 7. Silently obscure immediately on window blur / tab hidden (anti-Snipping Tool & external share screen)
        function handleFocusLoss() {
            if (shouldSuppressBlur()) {
                return;
            }
            engageShield();
        }

        function handleFocusReturn() {
            if (document.hidden) {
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

        // 8. Silently obscure when docked DevTools are open
        window.addEventListener('resize', function () {
            if (isNavigatingAway) {
                return;
            }
            const currentDpr = window.devicePixelRatio || 1;
            if (Math.abs(currentDpr - initialDpr) > 0.05) {
                return;
            }
            const widthDelta = window.outerWidth - window.innerWidth;
            const heightDelta = window.outerHeight - window.innerHeight;
            isDevtoolsDocked = (widthDelta - initialWidthDelta) > 220 || (heightDelta - initialHeightDelta) > 220;
            if (isDevtoolsDocked) {
                engageShield();
            } else {
                releaseShieldIfSafe();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReportProtection);
    } else {
        initReportProtection();
    }
})();
