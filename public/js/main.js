// Moonshine Technology - Interactive Scripts
document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
        mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => mobileMenu.classList.add('hidden')));
    }

    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealElements.forEach((el) => {
            if (el.getBoundingClientRect().top < window.innerHeight * 0.95) el.classList.add('active');
            observer.observe(el);
        });
    }

    const filterBtns = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    if (filterBtns.length && productCards.length) {
        filterBtns.forEach((btn) => btn.addEventListener('click', () => {
            filterBtns.forEach((b) => {
                b.classList.remove('bg-orange-600', 'text-white', 'shadow-sm');
                b.classList.add('bg-[#fdf8f2]', 'text-stone-700', 'border', 'border-orange-200');
            });
            btn.classList.add('bg-orange-600', 'text-white', 'shadow-sm');
            btn.classList.remove('bg-[#fdf8f2]', 'text-stone-700', 'border', 'border-orange-200');
            const filter = btn.getAttribute('data-filter');
            productCards.forEach((card) => {
                card.style.display = filter === 'all' || card.getAttribute('data-category') === filter ? 'flex' : 'none';
            });
        }));
    }
});
