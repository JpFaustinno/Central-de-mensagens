const textarea = document.querySelector('#mensagem');
const contador = document.querySelector('#contador');

if (textarea && contador) {
    const updateCounter = () => {
        contador.textContent = `${textarea.value.length}/500`;
    };

    textarea.addEventListener('input', updateCounter);
    updateCounter();
}

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const message = form.getAttribute('data-confirm');

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('.alert-dismissible').forEach((alert) => {
    if (window.bootstrap) {
        window.setTimeout(() => {
            const instance = bootstrap.Alert.getOrCreateInstance(alert);
            instance.close();
        }, 4500);
    }
});
