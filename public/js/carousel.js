/* Homepage 22-Section Report Preview Carousel */
document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('reportPreviewCarousel');
    if (!root) {
        return;
    }

    const track = root.querySelector('.report-carousel-track');
    const slides = root.querySelectorAll('.report-carousel-slide');
    const prevBtn = root.querySelector('[data-carousel-prev]');
    const nextBtn = root.querySelector('[data-carousel-next]');
    const counterEl = root.querySelector('[data-carousel-counter]');
    const progressEl = root.querySelector('[data-carousel-progress]');
    const tocButtons = root.querySelectorAll('[data-carousel-jump]');

    if (!track || slides.length === 0) {
        return;
    }

    let currentIndex = 0;

    function updateSlide(index, shouldScrollToc) {
        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

        if (counterEl) {
            counterEl.textContent = (currentIndex + 1) + ' / ' + slides.length;
        }

        if (progressEl) {
            const pct = Math.round(((currentIndex + 1) / slides.length) * 1000) / 10;
            progressEl.style.width = pct + '%';
        }

        tocButtons.forEach(function (btn) {
            const idx = parseInt(btn.getAttribute('data-carousel-jump'), 10);
            const isActive = idx === currentIndex;
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');

            if (isActive && shouldScrollToc) {
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            updateSlide(currentIndex - 1, true);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            updateSlide(currentIndex + 1, true);
        });
    }

    tocButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const idx = parseInt(btn.getAttribute('data-carousel-jump'), 10);
            if (!isNaN(idx)) {
                updateSlide(idx, false);
            }
        });
    });

    updateSlide(0, false);
});
