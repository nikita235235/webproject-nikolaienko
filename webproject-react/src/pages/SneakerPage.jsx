import { Link, useParams } from 'react-router-dom';
import { Alert } from '../components/Alert.jsx';
import { SneakerImage } from '../components/SneakerImage.jsx';
import { formatPrice } from '../utils/format.js';

export function SneakerPage({ store }) {
    const { id } = useParams(); // useParams завжди повертає рядок
    const sneaker = store.byId(Number(id));

    if (!sneaker) {
        return (
            <section className="page page--narrow">
                <Alert variant="warning">Кросівки з номером {id} не знайдено</Alert>
                <Link className="button button--secondary" to="/">
                    До каталогу
                </Link>
            </section>
        );
    }

    return (
        <section className="page page--narrow">
            <article className="card">
                <SneakerImage imageUrl={sneaker.imageUrl} name={sneaker.name} />
                <h1 className="card__title">{sneaker.name}</h1>
                <p className="card__text">{store.brandName(sneaker.brandId)}</p>
                <p className="card__text">{sneaker.describe()}</p>
                <div className="card__footer">
                    <span>{formatPrice(sneaker.price)}</span>
                    <Link className="button button--secondary" to="/">
                        До каталогу
                    </Link>
                </div>
            </article>
        </section>
    );
}
