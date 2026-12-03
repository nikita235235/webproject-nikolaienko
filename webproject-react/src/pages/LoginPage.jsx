import { useAuth } from '../context/AuthContext.jsx';
import { useLocation, useNavigate } from 'react-router-dom';
import { Button } from '../components/Button.jsx';

export function LoginPage() {
    const { login: onLogin } = useAuth();
    const navigate = useNavigate();
    const location = useLocation();
    // Повертаємо користувача на сторінку, з якої його перенаправили
    const from = location.state?.from?.pathname ?? '/';

    function handleLogin(role) {
        onLogin({ name: role === 'admin' ? 'Адміністратор' : 'Користувач', role });
        navigate(from, { replace: true });
    }

    return (
        <section className="page page--narrow">
            <h1>Вхід</h1>
            <p>Заглушка: справжню авторизацію буде підключено на наступних практичних.</p>
            <Button onClick={() => handleLogin('user')}>Увійти як користувач</Button>
            <Button variant="secondary" onClick={() => handleLogin('admin')}>
                Увійти як адміністратор
            </Button>
        </section>
    );
}
