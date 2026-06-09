document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initNavbar();
    initMobileMenu();
    initFaq();
    initScrollReveal();
    initCounters();
    initContactForm();
    showContactFlash();
    initHeroSlideshow();
});

function showContactFlash() {
    const el = document.getElementById('contactFlash');
    if (!el) return;
    const toast = document.createElement('div');
    toast.className = 'position-fixed bottom-0 end-0 m-4 p-3 rounded-3 shadow-lg';
    toast.style.cssText = 'background:#059669;color:#fff;z-index:9999';
    toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>' + el.dataset.message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
}

function initTheme() {
    const html = document.documentElement;
    const saved = localStorage.getItem('upf-theme') || 'light';
    html.setAttribute('data-theme', saved);
    updateThemeIcon(saved);

    document.getElementById('themeToggle')?.addEventListener('click', () => {
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('upf-theme', next);
        updateThemeIcon(next);
    });
}

function updateThemeIcon(theme) {
    const btn = document.getElementById('themeToggle');
    if (!btn) return;
    const icon = btn.querySelector('i');
    if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }
    btn.title = theme === 'dark'
        ? (btn.dataset.lightLabel || 'Light mode')
        : (btn.dataset.darkLabel || 'Dark mode');
}

function initNavbar() {
    const navbar = document.querySelector('.lp-navbar');
    if (!navbar) return;

    const navLinks = document.querySelectorAll('.lp-nav-links a[href^="#"]');

    const onScroll = () => {
        navbar.classList.toggle('scrolled', window.scrollY > 60);

        // Update active nav link based on scroll position
        let currentSection = '';
        const sections = document.querySelectorAll('section[id]');
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 120;
            if (window.scrollY >= sectionTop) {
                currentSection = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + currentSection) {
                link.classList.add('active');
            }
        });

        // Default to first link if at top
        if (window.scrollY < 100 && navLinks.length > 0) {
            navLinks.forEach(l => l.classList.remove('active'));
            navLinks[0].classList.add('active');
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initMobileMenu() {
    const toggle = document.getElementById('lpMenuToggle');
    const links = document.querySelector('.lp-nav-links');
    if (!toggle || !links) return;

    toggle.addEventListener('click', () => links.classList.toggle('open'));
    links.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => links.classList.remove('open'));
    });
}

function initFaq() {
    document.querySelectorAll('.faq-item button').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });
}

function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    reveals.forEach(el => observer.observe(el));
}

function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = parseInt(el.dataset.count, 10);
            const duration = 1500;
            const start = performance.now();

            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(target * eased).toLocaleString();
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target.toLocaleString();
            };
            requestAnimationFrame(step);
            observer.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach(c => observer.observe(c));
}

function initContactForm() {
    // Formulaire soumis côté serveur (validation Laravel + flash)
}

function initHeroSlideshow() {
    const slides = document.querySelectorAll('.hero-album-slides .album-slide');
    if (slides.length <= 1) return;
    
    let currentSlide = 0;
    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 4000); // Change image every 4 seconds
}
