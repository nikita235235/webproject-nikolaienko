import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { registerUser } from '../services/api.js';
import { Field } from '../components/Field.jsx';
import { Button } from '../components/Button.jsx';
import { Alert } from '../components/Alert.jsx';

export function RegisterPage() {
    const navigate = useNavigate();
    const [form,setForm] = useState({name:'',email:'',password:'',confirm:''});
    const [errors,setErrors] = useState({});
    const [message,setMessage] = useState('');
    const [busy,setBusy] = useState(false);
    const change = key => value => {setForm(old=>({...old,[key]:value}));setErrors(old=>({...old,[key]:''}));setMessage('');};
    async function submit(event) {
        event.preventDefault();setBusy(true);setErrors({});setMessage('');
        try {await registerUser(form);navigate('/login',{replace:true,state:{registered:true}});}
        catch(error) {setErrors(error.fields ?? {});setMessage(error.userMessage || 'Не вдалося зареєструватися');}
        finally {setBusy(false);}
    }
    return <section className="page page--narrow">
        <h1>Реєстрація</h1>
        {message && <Alert variant="error">{message}</Alert>}
        <form className="feedback__form" onSubmit={submit} noValidate>
            {[
                ['name','Ім’я','text'],['email','Електронна пошта','email'],['password','Пароль','password'],['confirm','Підтвердження пароля','password']
            ].map(([key,label,type])=><Field key={key} name={key} label={label} type={type} value={form[key]} onChange={change(key)} error={errors[key]}/>)}
            <Button type="submit" disabled={busy}>{busy?'Реєстрація…':'Зареєструватися'}</Button>
        </form>
        <p><Link to="/login">Вже є акаунт? Увійти</Link></p>
    </section>;
}
