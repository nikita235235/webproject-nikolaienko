import { useState } from 'react';
import { Field } from './Field.jsx';
import { Button } from './Button.jsx';
import { Alert } from './Alert.jsx';
import { sendFeedback } from '../services/api.js';
import { validate } from '../utils/validate.js';

const EMPTY_FORM = { name: '', email: '', size: '', message: '' };

export function FeedbackForm() {
    const [form, setForm] = useState(EMPTY_FORM);
    const [errors, setErrors] = useState({});
    const [status, setStatus] = useState('idle');
    const [serverError, setServerError] = useState('');

    // Зміна одного поля: новий об’єкт, а не зміна поточного
    const handleChange = (field) => (value) => {
        if (status === 'submitting') return;
        setForm(prev => ({ ...prev, [field]: value }));
        setErrors(prev => ({ ...prev, [field]: '' })); // помилка зникає під час редагування
        setStatus('idle');
        setServerError('');
    };

    async function handleSubmit(event) {
        event.preventDefault();
        if (status === 'submitting') return;
        const found = validate(form);
        setErrors(found);
        setStatus('idle');
        setServerError('');

        const names = Object.keys(found);
        if (names.length > 0) {
            event.currentTarget.elements[names[0]].focus();
            return;
        }

        setStatus('submitting');
        try {
            const simulateError = new URLSearchParams(window.location.search).get('feedback') === 'error';
            await sendFeedback(form, { simulateError });
            setForm(EMPTY_FORM);
            setStatus('success');
        } catch (error) {
            setServerError(error.status ? `Помилка сервера (HTTP ${error.status}). Спробуйте ще раз.` : 'Не вдалося надіслати повідомлення. Перевірте з’єднання.');
            setStatus('error');
        }
    }

    return (
        <section className="feedback" aria-labelledby="feedback-title">
            <h2 className="feedback__title" id="feedback-title">
                Зворотний зв’язок
            </h2>
            <form className="feedback__form" noValidate onSubmit={handleSubmit}>
                <Field label="Ім’я" name="name" value={form.name} error={errors.name} onChange={handleChange('name')} />
                <Field label="Електронна пошта" name="email" type="email" value={form.email} error={errors.email} onChange={handleChange('email')} />
                <Field label="Розмір взуття (EU)" name="size" value={form.size} error={errors.size} onChange={handleChange('size')} />
                <Field label="Повідомлення" name="message" multiline value={form.message} error={errors.message} onChange={handleChange('message')} />
                <Button type="submit" disabled={status === 'submitting'}>
                    {status === 'submitting' ? 'Надсилання…' : 'Надіслати'}
                </Button>
            </form>
            {status === 'success' && <Alert variant="success">Дякуємо! Повідомлення надіслано.</Alert>}
        {status === 'error' && <Alert variant="error">{serverError}</Alert>}
        </section>
    );
}
