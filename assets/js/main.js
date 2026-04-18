// GLAM Beauty - Scripts principaux

document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss alerts after 4s
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // Confirm before delete
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm || 'Confirmer cette action ?')) {
                e.preventDefault();
            }
        });
    });

    // Quantity input controls
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.qty-wrap').querySelector('.qty-input');
            let val = parseInt(input.value);
            if (this.dataset.action === 'plus') val = Math.min(val + 1, 99);
            if (this.dataset.action === 'minus') val = Math.max(val - 1, 1);
            input.value = val;
        });
    });

    // Smooth image fade on load
    document.querySelectorAll('.product-img-wrap img').forEach(img => {
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.4s';
        if (img.complete) {
            img.style.opacity = '1';
        } else {
            img.addEventListener('load', () => img.style.opacity = '1');
        }
    });
});
