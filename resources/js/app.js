import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initSidebar();
    initToasts();
    initPasswordToggle();
    initDemoLogin();
});

function initTheme() {
    const html = document.documentElement;
    const savedTheme = localStorage.getItem('upf-theme') || 'light';

    html.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    const button = document.getElementById('themeToggle');
    if (!button || button.dataset.themeReady === 'true') return;

    button.dataset.themeReady = 'true';
    button.addEventListener('click', () => {
        const nextTheme = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', nextTheme);
        localStorage.setItem('upf-theme', nextTheme);
        updateThemeIcon(nextTheme);
    });
}

function updateThemeIcon(theme) {
    const button = document.getElementById('themeToggle');
    if (!button) return;

    const icon = button.querySelector('i');
    if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }

    button.title = theme === 'dark' ? 'Mode clair' : 'Mode sombre';
    button.setAttribute('aria-label', theme === 'dark' ? 'Activer le mode clair' : 'Activer le mode sombre');
}

function initSidebar() {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!toggle || !sidebar) return;

    const open = () => {
        sidebar.classList.add('open');
        overlay?.classList.add('show');
        document.body.style.overflow = 'hidden';
    };

    const close = () => {
        sidebar.classList.remove('open');
        overlay?.classList.remove('show');
        document.body.style.overflow = '';
    };

    toggle.addEventListener('click', () => {
        sidebar.classList.contains('open') ? close() : open();
    });

    overlay?.addEventListener('click', close);
}

function initToasts() {
    const success = document.getElementById('flash-success');
    const error = document.getElementById('flash-error');

    if (success?.dataset.message) showToast(success.dataset.message, 'success');
    if (error?.dataset.message) showToast(error.dataset.message, 'error');
}

function showToast(message, type = 'success') {
    let container = document.querySelector('.toast-container-app');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container-app';
        document.body.appendChild(container);
    }

    const icon = type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger';
    const toast = document.createElement('div');
    toast.className = `toast-app ${type}`;
    toast.innerHTML = `<i class="bi ${icon} fs-5"></i><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        toast.style.transition = '0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 4500);
}

function initPasswordToggle() {
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.togglePassword);
            if (!input) return;
            const isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            btn.querySelector('i')?.classList.toggle('bi-eye');
            btn.querySelector('i')?.classList.toggle('bi-eye-slash');
        });
    });
}

function initDemoLogin() {
    document.querySelectorAll('[data-demo-email]').forEach(btn => {
        btn.addEventListener('click', () => {
            const emailInput = document.querySelector('input[name="email"]');
            const passInput = document.querySelector('input[name="password"]');
            if (emailInput) emailInput.value = btn.dataset.demoEmail;
            if (passInput) passInput.value = 'password';
        });
    });
}

window.showToast = showToast;
