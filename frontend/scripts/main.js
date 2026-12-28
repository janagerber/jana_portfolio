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

/* --- Overview Graphic Projects --- */
document.querySelectorAll('[data-module="overview_graphic_projects"]').forEach((module) => {
    const slides = module.querySelectorAll('.graphic-slide');
    const prevBtn = module.querySelector('.slider-prev');
    const nextBtn = module.querySelector('.slider-next');
    const slider = module.querySelector('.graphic-slider');
    let currentIndex = 0;

    // Wechselt die Klasse "is-active" auf den gewünschten Slide
    function showSlide(index) {
        slides[currentIndex].classList.remove('is-active');
        currentIndex = (index + slides.length) % slides.length;
        slides[currentIndex].classList.add('is-active');
    }

    // Pfeile ausblenden, falls es 0 oder 1 Grafikprojekt gibt
    if (slides.length <= 1) {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
        return;
    }

    // Klick-Steuerung für die Pfeile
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

/* --- Polaroid-Titel automatisch an die Kartenbreite anpassen --- */
function fitPolaroidCaptions() {
    const captions = document.querySelectorAll('[data-module="overview_photo_projects"] .polaroid-caption');

    captions.forEach((el) => {
        // Zuerst auf Standardgröße zurücksetzen
        el.style.fontSize = '';
        const style = window.getComputedStyle(el);
        let fontSize = parseFloat(style.fontSize);
        const minSize = 12; // Mindestgröße in px

        // So lange um 1px verkleinern, bis der Text sauber in die Box passt
        while (el.scrollWidth > el.clientWidth && fontSize > minSize) {
            fontSize -= 1;
            el.style.fontSize = `${fontSize}px`;
        }
    });
}

// Beim Laden, bei Fenstergrößenänderung und beim Slide-Wechsel ausführen
window.addEventListener('load', fitPolaroidCaptions);
window.addEventListener('resize', fitPolaroidCaptions);

document.addEventListener('click', (e) => {
    if (e.target.closest('.slider-prev, .slider-next')) {
        // kurz warten, bis der neue Slide sichtbar ist (display: flex)
        setTimeout(fitPolaroidCaptions, 20);
    }
});

/* --- Gallery Swiper (Mitte groß, links/rechts angeteast + Touch-Swipe + Fullscreen) --- */
function initGallerySwiper() {
    const gallery = document.querySelector('[data-page="project"] .gallery');
    if (!gallery) return;

    const track = gallery.querySelector('.gallery-track');
    const slides = gallery.querySelectorAll('.gallery-slide');
    const prevBtn = gallery.querySelector('.gallery-prev');
    const nextBtn = gallery.querySelector('.gallery-next');
    if (!track || !slides.length) return;

    let currentIndex = 0;

    function updateSwiper() {
        // Aktiven Slide markieren (skaliert ihn hoch und setzt opacity: 1)
        slides.forEach((slide, i) => {
            slide.classList.toggle('is-active', i === currentIndex);
        });

        // Aktiven Slide exakt in der Mitte des Viewports zentrieren
        const activeSlide = slides[currentIndex];
        const containerWidth = gallery.querySelector('.gallery-swiper').offsetWidth;
        const slideWidth = activeSlide.offsetWidth;
        const offset = (containerWidth / 2) - (slideWidth / 2) - activeSlide.offsetLeft;

        track.style.transform = `translate3d(${offset}px, 0, 0)`;
    }

    // Fullscreen-Overlay einmalig erstellen
    const lightbox = document.createElement('div');
    lightbox.className = 'gallery-lightbox';
    lightbox.innerHTML = `
        <button type="button" class="lightbox-close" aria-label="Schließen">&times;</button>
        <img class="lightbox-image" src="" alt="">
    `;
    document.body.appendChild(lightbox);

    const lightboxImg = lightbox.querySelector('.lightbox-image');
    const lightboxClose = lightbox.querySelector('.lightbox-close');

    function openLightbox(img) {
        lightboxImg.src = img.currentSrc || img.src;
        lightboxImg.alt = img.alt || '';
        lightbox.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('is-open');
        lightboxImg.src = '';
        document.body.style.overflow = '';
    }

    // Schließen per Klick auf Overlay / X oder Escape-Taste
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox || e.target === lightboxClose) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
            closeLightbox();
        }
    });

    // Klick auf Nachbarbild -> zentrieren | Klick auf mittleres Bild -> Fullscreen
    slides.forEach((slide, i) => {
        slide.addEventListener('click', () => {
            if (i !== currentIndex) {
                currentIndex = i;
                updateSwiper();
            } else {
                const img = slide.querySelector('.image');
                if (img) openLightbox(img);
            }
        });
    });

    if (slides.length <= 1) {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
    } else {
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                updateSwiper();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % slides.length;
                updateSwiper();
            });
        }

        // Swipen (Touch-Gesten für Mobile/Tablet)
        let touchStartX = 0;
        let touchEndX = 0;

        gallery.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        gallery.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    currentIndex = (currentIndex + 1) % slides.length;
                } else {
                    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                }
                updateSwiper();
            }
        }, { passive: true });
    }

    // Initiale Zentrierung beim Laden und bei Fenstergrößenänderung
    updateSwiper();
    window.addEventListener('resize', updateSwiper);
}

document.addEventListener('DOMContentLoaded', initGallerySwiper);