document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
        const sidebar = document.getElementById('sidebar');

        if (sidebar) {
            sidebar.classList.toggle('show');
        }
    });
});

document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        const message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});
