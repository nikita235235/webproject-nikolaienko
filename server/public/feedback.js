import { validate } from './validate.js';

const form = document.querySelector('#feedback-form');
form.addEventListener('submit', event => {
    const values = Object.fromEntries(new FormData(form));
    const errors = validate(values);
    for (const key of Object.keys(values)) {
        const input = form.elements[key];
        input.closest('.field').classList.toggle('field--invalid', Boolean(errors[key]));
        document.getElementById(key + '-error').textContent = errors[key] ?? '';
    }
    const first = Object.keys(errors)[0];
    if (first) {
        event.preventDefault();
        form.elements[first].focus();
    }
});
