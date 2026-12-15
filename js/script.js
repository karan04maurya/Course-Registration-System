// js/script.js
document.addEventListener("DOMContentLoaded", function() {
    // Automatically dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Confirm actions
    const confirmButtons = document.querySelectorAll('.btn-confirm');
    confirmButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if(!confirm(btn.getAttribute('data-confirm-message') || 'Are you sure you want to perform this action?')) {
                e.preventDefault();
            }
        });
    });
});
