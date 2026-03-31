/* ============================================================
   AcadMS — Main JS
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

    // ── SIDEBAR MOBILE TOGGLE ──────────────────────────────
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    function openSidebar() {
        sidebar?.classList.add('open');
        overlay?.classList.add('active');
    }
    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('active');
    }

    toggleBtn?.addEventListener('click', openSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // ── TOPBAR DATE ────────────────────────────────────────
    const dateEl = document.getElementById('topbarDate');
    if (dateEl) {
        const now = new Date();
        dateEl.textContent = now.toLocaleDateString('en-US', {
            weekday: 'short', year: 'numeric', month: 'short', day: 'numeric'
        });
    }

    // ── LIVE TABLE SEARCH ──────────────────────────────────
    const searchInput = document.getElementById('tableSearch');
    const tableBody   = document.getElementById('searchableBody');

    if (searchInput && tableBody) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            const rows = tableBody.querySelectorAll('tr');
            let visible = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const show = q === '' || text.includes(q);
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            // Update count badge if present
            const countBadge = document.getElementById('rowCount');
            if (countBadge) countBadge.textContent = visible;
        });
    }

    // ── DELETE CONFIRMATION ────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            const msg = this.dataset.confirm || 'Are you sure you want to delete this record?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ── AUTO-DISMISS ALERTS ────────────────────────────────
    document.querySelectorAll('.alert[data-autohide]').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        }, 4000);
    });

    // ── ANIMATE STAT VALUES (count-up) ─────────────────────
    document.querySelectorAll('.stat-value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10);
        if (isNaN(target)) return;
        let current = 0;
        const step = Math.max(1, Math.floor(target / 40));
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current;
            if (current >= target) clearInterval(timer);
        }, 25);
    });

});
