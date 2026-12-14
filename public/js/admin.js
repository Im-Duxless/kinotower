const toggle = document.querySelector('[data-password-toggle]');

if (toggle) {
    const password = document.getElementById(toggle.getAttribute('aria-controls'));
    toggle.hidden = false;

    toggle.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Скрыть пароль' : 'Показать пароль');
    });
}
