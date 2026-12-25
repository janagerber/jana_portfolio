/* --- Overview Film Projects --- */
document.querySelectorAll('[data-module="overview_film_projects"]').forEach((module) => {
    const slides = module.querySelectorAll('.project-slide');
    const prevBtn = module.querySelector('.slider-prev');
    const nextBtn = module.querySelector('.slider-next');
    const slider = module.querySelector('.projects-slider');
    let currentIndex = 0;

    function showSlide(index) {
        slides[currentIndex].classList.remove('is-active');
        currentIndex = (index + slides.length) % slides.length;
        slides[currentIndex].classList.add('is-active');
    }

    if (slides.length > 1) {
        if (prevBtn) {
            prevBtn.addEventListener('click', () => showSlide(currentIndex - 1));
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => showSlide(currentIndex + 1));
        }

        // Swipen (Touch-Gesten für Mobile/Tablet)
        let touchStartX = 0;
        let touchEndX = 0;

        if (slider) {
            slider.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            slider.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;

                if (Math.abs(diff) > 50) {
                    if (diff > 0) {
                        showSlide(currentIndex + 1);
                    } else {
                        showSlide(currentIndex - 1);
                    }
                }
            }, { passive: true });
        }
    }
});

/* --- Overview Photo Projects --- */
document.querySelectorAll('[data-module="overview_photo_projects"]').forEach((module) => {
    const slides = module.querySelectorAll('.photo-slide');
    const prevBtn = module.querySelector('.slider-prev');
    const nextBtn = module.querySelector('.slider-next');
    const slider = module.querySelector('.photo-slider');
    let currentIndex = 0;

    function showSlide(index) {
        slides[currentIndex].classList.remove('is-active');
        currentIndex = (index + slides.length) % slides.length;
        slides[currentIndex].classList.add('is-active');
    }

    if (slides.length <= 1) {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
        return;
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => showSlide(currentIndex - 1));
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => showSlide(currentIndex + 1));
    }

    // Swipen (Touch-Gesten für Mobile/Tablet)
    let touchStartX = 0;
    let touchEndX = 0;

    if (slider) {
        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        slider.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    showSlide(currentIndex + 1);
                } else {
                    showSlide(currentIndex - 1);
                }
            }
        }, { passive: true });
    }
});