// Animation hover boutons
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('mouseenter', () => {
        btn.classList.add('shadow');
    });
    btn.addEventListener('mouseleave', () => {
        btn.classList.remove('shadow');
    });
});

// Confirmation animée suppression
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', e => {
        if (!confirm('Confirmer la suppression ?')) {
            e.preventDefault();
        }
    });
});

// Auto-dismiss des messages flash (2s). Supporte le cas où le DOMContentLoaded est déjà passé.
function autoDismissAlerts(timeout = 2000) {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.classList.contains('no-auto')) return;

        setTimeout(() => {
            try {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            } catch (e) {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 300);
            }
        }, timeout);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => autoDismissAlerts(2000));
} else {
    autoDismissAlerts(2000);
}
