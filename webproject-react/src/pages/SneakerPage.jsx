import { Link, useLocation, useParams } from 'react-router-dom';
import { Alert } from '../components/Alert.jsx';
import { SneakerImage } from '../components/SneakerImage.jsx';
import { CatalogSkeleton } from '../components/CatalogSkeleton.jsx';
import { formatPrice } from '../utils/format.js';
import { getErrorMessage } from '../utils/errors.js';
import { getSneaker } from '../services/api.js';
import { useFetch } from '../hooks/useFetch.js';

export function SneakerPage() {
    const { id } = useParams();
    const { state } = useLocation();
    const ids = state?.catalogIds ?? [];
    const position = ids.indexOf(Number(id));
    const nextId = position >= 0 && ids.length > 1 ? ids[(position + 1) % ids.length] : null;
    const { data, status, error } = useFetch(getSneaker, id);

    if (status === 'loading') return <CatalogSkeleton />;
    if (status === 'error') {
        return (
            <section className="page page--narrow">
                <Alert variant={error?.status === 404 ? 'warning' : 'error'}>
                    {error?.status === 404 ? `Кросівки з номером ${id} не знайдено (404)` : getErrorMessage(error)}
                </Alert>
                <Link className="button button--secondary" to="/">До каталогу</Link>
            </section>
        );
    }

    const { sneaker, brandName } = data;
    return (
        <section className="page page--narrow">
            <article className="card">
                <SneakerImage imageUrl={sneaker.imageUrl} name={sneaker.name} />
                <h1 className="card__title">{sneaker.name}</h1>
                <p className="card__text">{brandName}</p>
                <p className="card__text">{sneaker.describe()}</p>
                <div className="card__footer">
                    <span>{formatPrice(sneaker.price)}</span>
                    {nextId && <Link className="button button--secondary" to={`/sneakers/${nextId}`} state={{ catalogIds: ids }}>Наступний товар</Link>}
                    <Link className="button button--secondary" to="/">До каталогу</Link>
                </div>
            </article>
        </section>
    );
}
