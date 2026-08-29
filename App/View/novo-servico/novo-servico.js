document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('service-form');

    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const price = document.getElementById('price');
        if (!price || Number(price.value) < 0) {
            event.preventDefault();
            alert('O valor do serviço não pode ser negativo.');
        }
    });
});
