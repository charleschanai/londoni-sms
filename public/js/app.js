/* ═══════════════════════════════════════════════════════════════════
   LONDONI SMS — Main JavaScript
   ═══════════════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function () {

    // ─── Sidebar Toggle (Mobile) ────────────────────────────────────
    const sidebar        = document.getElementById('sidebar');
    const toggleBtn      = document.getElementById('sidebarToggle');
    const closeBtn       = document.getElementById('sidebarClose');
    const overlay        = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar?.classList.add('open');
        overlay?.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
        document.body.style.overflow = '';
    }

    toggleBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // Close on resize if desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) closeSidebar();
    });

    // ─── Auto-dismiss alerts ────────────────────────────────────────
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 6000);
    });

    // ─── Active nav highlighting (on page load) ─────────────────────
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (link.href === window.location.href) {
            link.closest('.nav-item')?.classList.add('active');
        }
    });

    // ─── Tooltip initialization ─────────────────────────────────────
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));

    // ─── Confirm dialogs ────────────────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const msg = this.dataset.confirm || 'Je, una uhakika?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ─── Form submission loading state ──────────────────────────────
    document.querySelectorAll('form.lsms-form').forEach(form => {
        form.addEventListener('submit', function () {
            const btn = this.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                const original = btn.innerHTML;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Subiri...`;
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = original;
                }, 10000);
            }
        });
    });

    // ─── Search input debounce ──────────────────────────────────────
    const searchInput = document.getElementById('lsmsSearch');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const form = this.closest('form');
                if (form) form.submit();
            }, 500);
        });
    }

    // ─── Print button ───────────────────────────────────────────────
    document.querySelectorAll('.btn-print').forEach(btn => {
        btn.addEventListener('click', () => window.print());
    });

    // ─── Counter animations (stat numbers) ──────────────────────────
    function animateCounter(el) {
        const target = parseInt(el.textContent.replace(/[^0-9]/g, ''));
        if (isNaN(target) || target === 0) return;
        let start = 0;
        const duration = 1000;
        const step = Math.ceil(target / (duration / 16));
        const timer = setInterval(() => {
            start += step;
            if (start >= target) {
                el.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                el.textContent = start.toLocaleString();
            }
        }, 16);
    }

    document.querySelectorAll('.stat-num').forEach(el => {
        // Only animate if purely numeric
        if (/^[\d,]+$/.test(el.textContent.trim())) {
            animateCounter(el);
        }
    });

    // ─── Marks table: keyboard navigation ──────────────────────────
    const marksInputs = document.querySelectorAll('.marks-input');
    if (marksInputs.length) {
        marksInputs.forEach((input, i) => {
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === 'ArrowDown') {
                    e.preventDefault();
                    marksInputs[i + 1]?.focus();
                }
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    marksInputs[i - 1]?.focus();
                }
            });
        });
    }

});
