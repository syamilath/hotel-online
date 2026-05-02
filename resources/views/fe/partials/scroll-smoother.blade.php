<script src="https://unpkg.com/@studio-freight/lenis@1.0.34/dist/lenis.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inisialisasi Lenis
        const lenis = new Lenis({
            duration: 1.2, // Durasi scroll (semakin besar semakin lambat/smooth)
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), // Gaya perlambatan
            direction: 'vertical',
            gestureDirection: 'vertical',
            smooth: true,
            mouseMultiplier: 1,
            smoothTouch: false, // Biasanya dimatikan di mobile agar terasa natural
            touchMultiplier: 2,
        });

        // Integrasikan dengan RequestAnimationFrame
        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }

        requestAnimationFrame(raf);

        // Simpan instance lenis ke global window agar bisa diakses script lain
        window.lenis = lenis;

        // Opsional: Integrasikan dengan AOS (Animasi on Scroll) Anda
        lenis.on('scroll', () => {
            // Trigger scroll event untuk AOS
            window.dispatchEvent(new Event('scroll'));
        });
    });
</script>