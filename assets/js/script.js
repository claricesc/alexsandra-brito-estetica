document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    const cpf = document.querySelectorAll('input[name="cpf"]');
    cpf.forEach(input => input.addEventListener('input', () => {
        const digits = input.value.replace(/\D/g, '').slice(0, 11);
        if (digits.length <= 3) input.value = digits;
        else if (digits.length <= 6) input.value = digits.replace(/(\d{3})(\d+)/, '$1.$2');
        else if (digits.length <= 9) input.value = digits.replace(/(\d{3})(\d{3})(\d+)/, '$1.$2.$3');
        else input.value = digits.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
    }));

    const params = new URLSearchParams(window.location.search);
    const error = params.get('erro');
    if (error && window.location.pathname.endsWith('/agendar.php')) {
        const form = document.querySelector('.form-card');
        if (form) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-error';
            alert.textContent = error;
            form.insertBefore(alert, form.children[1]);
        }
    }
});
