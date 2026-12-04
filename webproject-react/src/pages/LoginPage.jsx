import { useState } from 'react';
import { useAuth } from '../context/AuthContext.jsx';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { Button } from '../components/Button.jsx';
import { Field } from '../components/Field.jsx';
import { Alert } from '../components/Alert.jsx';

export function LoginPage() {
    const { login } = useAuth();
    const navigate = useNavigate();
    const location = useLocation();
    const [form,setForm] = useState({email:'',password:''});
    const [errors,setErrors] = useState({});
    const [message,setMessage] = useState('');
    const [busy,setBusy] = useState(false);
    const change = key => value => {setForm(old=>({...old,[key]:value}));setErrors(old=>({...old,[key]:''}));setMessage('');};
    async function submit(event) {
        event.preventDefault();
        setBusy(true);setErrors({});setMessage('');
        try {
            await login(form);
            navigate(location.state?.from?.pathname ?? '/', {replace:true});
        } catch(error) {
            setErrors(error.fields ?? {});
            setMessage(error.userMessage || 'Не вдалося увійти. Перевірте з’єднання.');
        } finally {setBusy(false);}
    }
    return (
        <section className="page page--narrow">
            <h1>Вхід</h1>
            {location.state?.registered && <Alert variant="success">Реєстрація успішна. Увійдіть у свій акаунт.</Alert>}
            {message && <Alert variant="error">{message}</Alert>}
            <form className="feedback__form" onSubmit={submit} noValidate>
                <Field label="Електронна пошта" name="email" type="email" value={form.email} onChange={change('email')} error={errors.email}/>
                <Field label="Пароль" name="password" type="password" value={form.password} onChange={change('password')} error={errors.password}/>
                <Button type="submit" disabled={busy}>{busy?'Вхід…':'Увійти'}</Button>
            </form>
            <p><Link to="/register">Створити акаунт</Link></p>
        </section>
    );
}
