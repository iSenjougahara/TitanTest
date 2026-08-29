document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const name = form.querySelector('input[name="name"]');
        const email = form.querySelector('input[name="email"]');
        const password = form.querySelector('input[type="password"]');

        if (!name || !email || !password) {
            return;
        }

        if (name.value.trim().length < 2) {
            event.preventDefault();
            alert('O nome deve ter pelo menos 2 caracteres.');
            return;
        }

        if (!email.value.includes('@')) {
            event.preventDefault();
            alert('Informe um email valido.');
            return;
        }

        if (password.value.trim().length < 6) {
            event.preventDefault();
            alert('A senha deve ter pelo menos 6 caracteres.');
        }
    });
});
