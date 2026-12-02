import { Link } from 'react-router-dom';

export function NotFoundPage() {
    return (
        <section className="page page--narrow">
            <h1>404</h1>
            <p>Сторінку не знайдено.</p>
            <Link className="button button--primary" to="/">
                На головну
            </Link>
        </section>
    );
}
