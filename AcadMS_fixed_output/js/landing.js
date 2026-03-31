/* ============================================================
   AcadMS — Landing Page JS
   Handles only UI effects (scroll animations, etc.)
   Login modals are handled inline in index.php
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

    // ── Escape key closes any open modal ──────────────────
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            ['admin','faculty','student'].forEach(role => {
                const el = document.getElementById(role + 'Modal');
                if (el) el.classList.remove('active');
            });
        }
    });

});
