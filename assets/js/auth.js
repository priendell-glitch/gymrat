(() => {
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
