// assets/js/slider.js

document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    let currentSlide = 0;
    const slideInterval = 4000; // Geser otomatis setiap 4 detik

    if (slides.length === 0) return;

    function showSlide(index) {
        // Reset semua slide dan dot
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Aktifkan slide dan dot yang dipilih
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }

    // Jalankan slide otomatis
    let timer = setInterval(nextSlide, slideInterval);

    // Navigasi manual via Dot
    dots.forEach(dot => {
        dot.addEventListener('click', (e) => {
            clearInterval(timer); // Hentikan auto-slide sebentar saat di-klik manual
            const slideTo = parseInt(e.target.getAttribute('data-slide'));
            showSlide(slideTo);
            timer = setInterval(nextSlide, slideInterval); // Jalankan kembali
        });
    });
});