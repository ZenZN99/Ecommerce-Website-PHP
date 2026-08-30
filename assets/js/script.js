/* =========================================================
   Zen Store - Front-end interactions
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* Mobile menu toggle */
    const mobileToggle = document.getElementById('mobileToggle');
    const mainNav = document.querySelector('.main-nav');

    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', function () {
            mainNav.classList.toggle('open');
        });
    }

    /* Quantity stepper on product detail page */
    const qtyInput = document.getElementById('qty');
    const qtyButtons = document.querySelectorAll('.qty-btn');

    qtyButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!qtyInput) return;
            let value = parseInt(qtyInput.value, 10) || 1;
            const max = parseInt(qtyInput.max, 10) || 9999;
            const min = parseInt(qtyInput.min, 10) || 1;

            if (btn.dataset.action === 'plus') {
                value = Math.min(value + 1, max);
            } else {
                value = Math.max(value - 1, min);
            }
            qtyInput.value = value;
        });
    });

    /* Auto-dismiss alerts after 4 seconds */
    document.querySelectorAll('.alert').forEach(function (alertEl) {
        setTimeout(function () {
            alertEl.style.transition = 'opacity 0.4s ease';
            alertEl.style.opacity = '0';
            setTimeout(function () { alertEl.remove(); }, 400);
        }, 4000);
    });

});
