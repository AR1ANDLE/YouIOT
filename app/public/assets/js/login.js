const passwordField = document.querySelector('#password');
const passwordToggle = document.querySelector('.password-toggle');
const passwordHelpToggle = document.querySelector('.text-action[aria-controls="password-help"]');
const passwordHelp = document.querySelector('#password-help');

passwordToggle?.addEventListener('click', () => {
    if (!passwordField) {
        return;
    }

    const showPassword = passwordField.type === 'password';
    passwordField.type = showPassword ? 'text' : 'password';
    passwordToggle.setAttribute('aria-pressed', String(showPassword));
    passwordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
});

passwordHelpToggle?.addEventListener('click', () => {
    if (!passwordHelp) {
        return;
    }

    const showHelp = passwordHelp.hidden;
    passwordHelp.hidden = !showHelp;
    passwordHelpToggle.setAttribute('aria-expanded', String(showHelp));
});
