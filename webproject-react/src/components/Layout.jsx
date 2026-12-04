import { useState } from 'react';
import { Alert } from './Alert.jsx';
import { useAuth } from '../context/AuthContext.jsx';
import { Outlet } from 'react-router-dom';
import { Header } from './Header.jsx';
import { Footer } from './Footer.jsx';
import { Button } from './Button.jsx';

export function Layout() {
    const { user, loading, logout: onLogout } = useAuth();
    const [error,setError] = useState('');
    const [busy,setBusy] = useState(false);
    async function logout() {setBusy(true);setError('');try{await onLogout();}catch(e){setError('Не вдалося вийти. Спробуйте ще раз.');}finally{setBusy(false);}}
    const links = [
        { label: 'Каталог', to: '/', end: true },
        { label: 'Вибране', to: '/favorites' },
    ];
    if (user?.role === 'admin') links.push({ label: 'Додати товар', to: '/admin/sneakers/new' });
    if (!user && !loading) links.push({ label: 'Вхід', to: '/login' }, { label: 'Реєстрація', to: '/register' });

    return (
        <>
            <Header links={links}>
                {user && (
                    <Button variant="ghost" onClick={logout} disabled={busy}>
                        Вийти ({user.name})
                    </Button>
                )}
            </Header>
            <main className="main-content">
                {error && <Alert variant="error">{error}</Alert>}
                <Outlet />
            </main>
            <Footer year={2026} />
        </>
    );
}
