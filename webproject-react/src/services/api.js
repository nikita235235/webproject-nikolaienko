import { listBrands, toSneaker } from './transform.js';
import { readCache, writeCache } from './cache.js';

const BASE_URL = 'https://dummyjson.com';
const CATEGORY = 'mens-shoes';

export class HttpError extends Error {
    constructor(status, statusText) {
        super(`HTTP ${status}: ${statusText}`);
        this.name = 'HttpError';
        this.status = status;
    }
}

async function request(path, { signal, force = false } = {}) {
    if (!force) {
        const cached = readCache(path);
        if (cached) return cached;
    }
    const response = await fetch(`${BASE_URL}${path}`, { signal });
    if (!response.ok) throw new HttpError(response.status, response.statusText);
    const data = await response.json();
    if (!force) writeCache(path, data);
    return data;
}

function toResult(products) {
    return { sneakers: products.map(toSneaker), brands: listBrands() };
}

export async function getCatalog(options) {
    const data = await request(`/products/category/${CATEGORY}`, { ...options, force: true });
    return toResult(data.products ?? []);
}

export async function searchSneakers(query, options) {
    const data = await request(`/products/search?q=${encodeURIComponent(query)}`, options);
    const products = (data.products ?? []).filter(raw => raw.category === CATEGORY);
    return toResult(products);
}

// Завантаження одного товару за параметром маршруту.
export async function getSneaker(options, id) {
    const raw = await request(`/products/${encodeURIComponent(id)}`, { ...options, force: true });
    if (raw.category !== CATEGORY) throw new HttpError(404, 'Not Found');
    const sneaker = toSneaker(raw);
    return { sneaker, brandName: raw.brand ?? 'Без бренду' };
}

// Тимчасовий навчальний API; на ПР17 замінимо адресу на PHP API.
export async function sendFeedback(form, { simulateError = false } = {}) {
    const response = await fetch(`/api/feedback${simulateError ? '?fail=1' : ''}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(form),
    });
    if (!response.ok) throw new HttpError(response.status, response.statusText);
    return response.json();
}
