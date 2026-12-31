const registerForm = document.querySelector('.register-form');
const passwordFields = [...document.querySelectorAll('.register-form input[type="password"]')];

document.querySelectorAll('.password-toggle').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const passwordField = document.getElementById(toggle.getAttribute('aria-controls'));

        if (!(passwordField instanceof HTMLInputElement)) {
            return;
        }

        const showPassword = passwordField.type === 'password';
        passwordField.type = showPassword ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(showPassword));
        toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
    });
});

const password = document.querySelector('#password');
const confirmPassword = document.querySelector('#confirm-password');

const validatePasswordMatch = () => {
    if (password instanceof HTMLInputElement && confirmPassword instanceof HTMLInputElement) {
        confirmPassword.setCustomValidity(
            confirmPassword.value && confirmPassword.value !== password.value
                ? 'Passwords do not match.'
                : '',
        );
    }
};

passwordFields.forEach((field) => field.addEventListener('input', validatePasswordMatch));
registerForm?.addEventListener('submit', validatePasswordMatch);
