import { useState } from 'react';
import { SearchField } from '../components/SearchField.jsx';
import { SortSelect } from '../components/SortSelect.jsx';
import { CategoryFilter } from '../components/CategoryFilter.jsx';
import { SneakerList } from '../components/SneakerList.jsx';
import { FeedbackForm } from '../components/FeedbackForm.jsx';
import { getCatalog } from '../services/api.js';
import { useFetch } from '../hooks/useFetch.js';

export function CatalogPage() {
    const [query, setQuery] = useState('');
    const [brandId, setBrandId] = useState(null);
    const [sort, setSort] = useState('title');
    const { data, status, error } = useFetch(getCatalog);
    const brands = data?.brands ?? [];
    const found = (data?.sneakers ?? []).filter(item =>
        item.matches(query) && (!brandId || item.brandId === brandId));
    const visible = [...found].sort((a, b) => {
        if (sort === 'price-asc') return a.price - b.price;
        if (sort === 'price-desc') return b.price - a.price;
        return a.name.localeCompare(b.name, 'uk');
    });

    return (
        <>
            <h1>Популярні кросівки</h1>
            <section className="toolbar" aria-label="Пошук і фільтри">
                <SearchField value={query} onChange={setQuery} />
                <SortSelect value={sort} onChange={setSort} />
                <CategoryFilter categories={brands} value={brandId} onChange={setBrandId} />
            </section>
            <SneakerList status={status} error={error} items={visible}
                getBrandName={id => brands.find(brand => brand.id === id)?.name ?? 'Невідомий бренд'} />
            <FeedbackForm />
        </>
    );
}
