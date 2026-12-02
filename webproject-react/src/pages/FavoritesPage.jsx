export function FavoritesPage({ user }) {
    return (
        <section className="page page--narrow">
            <h1>Вибране</h1>
            <p>Користувач: {user.name}. Тут буде список збережених кросівок.</p>
        </section>
    );
}
