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
