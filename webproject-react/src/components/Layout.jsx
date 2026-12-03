import { useAuth } from '../context/AuthContext.jsx';
import { Outlet } from 'react-router-dom';
import { Header } from './Header.jsx';
import { Footer } from './Footer.jsx';
import { Button } from './Button.jsx';

export function Layout() {
    const { user, logout: onLogout } = useAuth();
    const links = [
        { label: 'Каталог', to: '/', end: true },
        { label: 'Вибране', to: '/favorites' },
    ];
    if (user?.role === 'admin') links.push({ label: 'Додати товар', to: '/admin/sneakers/new' });
    if (!user) links.push({ label: 'Вхід', to: '/login' });

    return (
        <>
            <Header links={links}>
                {user && (
                    <Button variant="ghost" onClick={onLogout}>
                        Вийти ({user.name})
                    </Button>
                )}
            </Header>
            <main className="main-content">
                <Outlet />
            </main>
            <Footer year={2026} />
        </>
    );
}
