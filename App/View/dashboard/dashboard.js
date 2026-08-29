document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-confirm').forEach((button) => {
        button.addEventListener('click', (event) => {
            const action = button.dataset.action || 'this action';
            const confirmed = window.confirm(`Deseja ${action}?`);
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});
