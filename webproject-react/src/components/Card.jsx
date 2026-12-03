import { Link } from 'react-router-dom';
import { SneakerImage } from './SneakerImage.jsx';
import { formatPrice } from '../utils/format.js';

export function Card({ id, name, price, imageUrl, brandName, featured = false, catalogIds }) {
    return (
        <article className={`card${featured ? ' card--featured' : ''}`}>
            <SneakerImage imageUrl={imageUrl} name={name} />
            <h3 className="card__title">{name}</h3>
            <p className="card__text">{brandName}</p>
            <div className="card__footer">
                <span>{formatPrice(price)}</span>
                <Link className="button button--secondary" to={`/sneakers/${id}`} state={{ catalogIds }}>
                    Детальніше
                </Link>
            </div>
        </article>
    );
}
