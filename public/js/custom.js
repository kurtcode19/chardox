// Toggle sidebar with state persistence
const menuToggle = document.getElementById('menu-toggle');
const sidebarEl = document.getElementById('sidebar-wrapper');
if (menuToggle && sidebarEl) {
    menuToggle.addEventListener('click', function () {
        sidebarEl.classList.toggle('toggled');
    });
}

// Live operational clock in portal top bar
const liveClock = document.getElementById('live-clock');
if (liveClock) {
    const updateClock = () => {
        const now = new Date();
        liveClock.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    };
    updateClock();
    setInterval(updateClock, 1000);
}

// Smooth number count-up for KPI elements with [data-countup]
document.querySelectorAll('[data-countup]').forEach(function (el) {
    const target = parseFloat(el.dataset.countup);
    if (Number.isNaN(target) || target === 0) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const isCurrency = el.dataset.format === 'currency';
    const duration = 520;
    const start = performance.now();

    const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = target * eased;
        el.textContent = isCurrency
            ? '₱' + current.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })
            : Math.round(current).toLocaleString();
        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };
    requestAnimationFrame(step);
});

// Trigger a brief CSS animation class cleanly
window.pulseElement = function (el, className) {
    if (!el) return;
    el.classList.remove(className);
    void el.offsetWidth;
    el.classList.add(className);
};

// CSRF token helpers for fetch() requests
window.getCsrfToken = function () {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
};

window.updateCsrfToken = function (newToken) {
    if (!newToken) return;
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) {
        meta.setAttribute('content', newToken);
    }
    document.querySelectorAll('input[name="csrf_test_name"]').forEach(function (input) {
        input.value = newToken;
    });
};
