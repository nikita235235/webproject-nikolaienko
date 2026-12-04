import { useEffect, useState } from 'react';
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
    const [page, setPage] = useState(1);
    const [rememberedBrands, setRememberedBrands] = useState([]);
    const filters = new URLSearchParams({ q: query, category: brandId ?? 0, sort, page, limit: 5 }).toString();
    const { data, status, error } = useFetch(getCatalog, filters);
    const brands = data?.brands ?? rememberedBrands;
    useEffect(() => { if (data?.brands) setRememberedBrands(data.brands); }, [data]);
    const changeFilter = setter => value => { setter(value); setPage(1); };

    return (
        <>
            <h1>Популярні кросівки</h1>
            <section className="toolbar" aria-label="Пошук і фільтри">
                <SearchField value={query} onChange={changeFilter(setQuery)} />
                <SortSelect value={sort} onChange={changeFilter(setSort)} />
                <CategoryFilter categories={brands} value={brandId} onChange={changeFilter(setBrandId)} />
            </section>
            <SneakerList status={status} error={error} items={data?.sneakers ?? []}
                getBrandName={id => brands.find(brand => brand.id === id)?.name ?? 'Невідомий бренд'} />
            {status === 'success' && <nav aria-label="Посторінкове виведення" style={{display:'flex', gap:'12px', alignItems:'center', margin:'20px 0', flexWrap:'wrap'}}>
                <button className="button button--secondary" disabled={page <= 1} onClick={() => setPage(p => p - 1)}>Назад</button>
                <span>Сторінка {data.meta.page} з {data.meta.pages} · Усього: {data.meta.total}</span>
                <button className="button button--secondary" disabled={page >= data.meta.pages} onClick={() => setPage(p => p + 1)}>Далі</button>
            </nav>}
            <FeedbackForm />
        </>
    );
}
