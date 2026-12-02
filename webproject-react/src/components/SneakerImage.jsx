export function SneakerImage({ imageUrl, name }) {
    // У масиві-заглушці фото ще немає (шляхи img/…), тому для них показуємо заглушку
    const hasImage = typeof imageUrl === 'string' && imageUrl.startsWith('http');

    return hasImage ? (
        <img className="card__image" src={imageUrl} alt={name} loading="lazy" />
    ) : (
        <div className="card__image" role="img" aria-label={name} />
    );
}
