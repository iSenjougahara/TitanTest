const form = document.getElementById('login-form');

if (form) {
    form.addEventListener('submit', function (event) {
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const message = document.getElementById('message');

        const validEmail = email.includes('@');
        const validPassword = password.length >= 6;

        if (!validEmail || !validPassword) {
            event.preventDefault();
            message.textContent = 'Informe um email valido e uma senha com pelo menos 6 caracteres.';
            message.style.color = 'red';
        }
    });
}