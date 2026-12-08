/* 22-Section Report Reader Navigation */
document.addEventListener('DOMContentLoaded', function () {
    const reader = document.getElementById('reportReader');
    if (!reader) {
        return;
    }

    const sections = Array.from(reader.querySelectorAll('[data-report-section]'));
    const navButtons = Array.from(document.querySelectorAll('[data-jump-section]'));
    const mobileSelect = document.getElementById('reportMobileSelect');
    const prevBtn = document.getElementById('reportPrevBtn');
    const nextBtn = document.getElementById('reportNextBtn');
    const currentIndicator = document.getElementById('reportCurrentSectionLabel');

    if (sections.length === 0) {
        return;
    }

    let activeNumber = 1;

    function showSection(sectionNumber, scrollToTop = true) {
        const target = sections.find(el => parseInt(el.dataset.reportSection, 10) === sectionNumber);
        if (!target) {
            return;
        }

        activeNumber = sectionNumber;

        sections.forEach(function (el) {
            const num = parseInt(el.dataset.reportSection, 10);
            el.classList.toggle('d-none', num !== activeNumber);
        });

        navButtons.forEach(function (btn) {
            const num = parseInt(btn.dataset.jumpSection, 10);
            btn.classList.toggle('active', num === activeNumber);
        });

        if (mobileSelect) {
            mobileSelect.value = String(activeNumber);
        }

        if (currentIndicator) {
            currentIndicator.textContent = 'Bagian ' + activeNumber + ' dari ' + sections.length;
        }

        if (prevBtn) {
            prevBtn.disabled = activeNumber <= 1;
        }
        if (nextBtn) {
            nextBtn.disabled = activeNumber >= sections.length;
        }

        if (scrollToTop) {
            reader.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    navButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const num = parseInt(btn.dataset.jumpSection, 10);
            if (!isNaN(num)) {
                showSection(num, true);
            }
        });
    });

    if (mobileSelect) {
        mobileSelect.addEventListener('change', function () {
            const num = parseInt(mobileSelect.value, 10);
            if (!isNaN(num)) {
                showSection(num, true);
            }
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (activeNumber > 1) {
                showSection(activeNumber - 1, true);
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            if (activeNumber < sections.length) {
                showSection(activeNumber + 1, true);
            }
        });
    }

    // Support URL hash #bagian-N
    const hashMatch = window.location.hash.match(/^#bagian-(\d+)$/);
    if (hashMatch) {
        const num = parseInt(hashMatch[1], 10);
        if (num >= 1 && num <= sections.length) {
            showSection(num, false);
            return;
        }
    }

    showSection(1, false);
});
