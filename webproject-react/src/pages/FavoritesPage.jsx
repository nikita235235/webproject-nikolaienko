import { useAuth } from '../context/AuthContext.jsx';
export function FavoritesPage() {
    const { user } = useAuth();
    return (
        <section className="page page--narrow">
            <h1>Вибране</h1>
            <p>Користувач: {user.name}. Тут буде список збережених кросівок.</p>
        </section>
    );
}
