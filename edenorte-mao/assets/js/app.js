document.addEventListener('DOMContentLoaded', function() {

    // === MOBILE NAVIGATION TOGGLE ===
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('is-active');
            navMenu.classList.toggle('is-active');
        });
    }

    // === STICKY NAVBAR LOGIC ===
    const header = document.querySelector('.header');
    // Agrega la clase 'scrolled' al header cuando el scroll pasa los 50px
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // === SLIDER / CAROUSEL LOGIC ===
    const slider = document.getElementById('slider');
    if (slider) {
        const sliderWrapper = slider.querySelector('.slider__wrapper');
        const slides = slider.querySelectorAll('.slider__slide');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');

        let currentSlide = 0;
        let autoplayInterval = null;
        const autoplayDelay = 4000; // 4 segundos

        function goToSlide(slideIndex) {
            slides[currentSlide].classList.remove('active');

            // Bounds check
            if (slideIndex < 0) {
                currentSlide = slides.length - 1;
            } else if (slideIndex >= slides.length) {
                currentSlide = 0;
            } else {
                currentSlide = slideIndex;
            }

            sliderWrapper.style.transform = `translateX(-${currentSlide * 100}%)`;
            slides[currentSlide].classList.add('active');
        }

        function nextSlide() {
            goToSlide(currentSlide + 1);
        }

        function prevSlide() {
            goToSlide(currentSlide - 1);
        }

        // --- Event Listeners for Buttons ---
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                resetAutoplay();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                resetAutoplay();
            });
        }

        // --- Autoplay Functionality ---
        function startAutoplay() {
            // Inicia el autoplay solo si no está ya corriendo
            if (!autoplayInterval) {
                autoplayInterval = setInterval(nextSlide, autoplayDelay);
            }
        }

        function stopAutoplay() {
            clearInterval(autoplayInterval);
            autoplayInterval = null;
        }

        function resetAutoplay() {
            stopAutoplay();
            startAutoplay();
        }

        // Pausa el carrusel cuando el mouse está sobre él
        slider.addEventListener('mouseenter', stopAutoplay);
        // Reanuda el carrusel cuando el mouse sale
        slider.addEventListener('mouseleave', startAutoplay);

        // Iniciar el carrusel
        if(slides.length > 0) {
           goToSlide(0); // Posiciona el slider en el inicio
           startAutoplay();
        }
    }

});
