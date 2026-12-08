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
    const tocButtons = document.querySelectorAll('[data-carousel-jump]');

    if (!track || slides.length === 0) {
        return;
    }

    let currentIndex = 0;

    function updateSlide(index) {
        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

        if (counterEl) {
            counterEl.textContent = (currentIndex + 1) + ' / ' + slides.length;
        }

        tocButtons.forEach(function (btn) {
            const idx = parseInt(btn.getAttribute('data-carousel-jump'), 10);
            btn.classList.toggle('active', idx === currentIndex);
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            updateSlide(currentIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            updateSlide(currentIndex + 1);
        });
    }

    tocButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const idx = parseInt(btn.getAttribute('data-carousel-jump'), 10);
            if (!isNaN(idx)) {
                updateSlide(idx);
            }
        });
    });

    updateSlide(0);
});
