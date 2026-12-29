(() => {
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        const input = document.getElementById(toggle.getAttribute('aria-controls') || '');
        if (!input) return;

        toggle.addEventListener('click', () => {
            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(showPassword));
            toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            toggle.setAttribute('title', showPassword ? 'Hide password' : 'Show password');
            input.focus();
        });
    });

    const forgotTrigger = document.querySelector('#forgot-trigger');
    const forgotNote = document.querySelector('#forgot-note');
    if (forgotTrigger && forgotNote) {
        forgotTrigger.addEventListener('click', () => {
            const expanded = forgotTrigger.getAttribute('aria-expanded') === 'true';
            forgotTrigger.setAttribute('aria-expanded', String(!expanded));
            forgotNote.hidden = expanded;
        });
    }
})();
