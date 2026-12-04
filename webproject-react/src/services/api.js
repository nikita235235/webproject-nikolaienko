import { Sneaker } from '../models/Sneaker.js';

const BASE_URL = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/$/, '');

export class HttpError extends Error {
    constructor(status, statusText) {
        super(`HTTP ${status}: ${statusText}`);
        this.name = 'HttpError';
        this.status = status;
    }
}

async function request(path, { signal, method = 'GET', body } = {}) {
    const response = await fetch(`${BASE_URL}${path}`, {
        signal, method,
        ...(body !== undefined ? {
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body),
        } : {}),
    });
    if (!response.ok) throw new HttpError(response.status, response.statusText);
    return response.status === 204 ? null : response.json();
}

function toSneaker(raw) {
    return Sneaker.fromObject({
        id: Number(raw.id),
        brandId: Number(raw.brand_id),
        name: raw.name,
        price: Number(raw.price),
        imageUrl: raw.image_url ?? '',
    });
}

export async function getCatalog(options, filters = '') {
    const params = new URLSearchParams(filters);
    if (!params.has('limit')) params.set('limit', '5');
    const { data, meta } = await request(`/sneakers?${params}`, options);
    return {
        sneakers: data.map(toSneaker),
        brands: meta.brands.map(brand => ({ id: Number(brand.id), name: brand.name })),
        meta,
    };
}
export async function searchSneakers(query, options) {
    return getCatalog(options, new URLSearchParams({ q: query }).toString());
}
export async function getSneaker(options, id) {
    const { data } = await request(`/sneakers/${encodeURIComponent(id)}`, options);
    return { sneaker: toSneaker(data), brandName: data.brand_name ?? 'Без бренду' };
}
export async function sendFeedback(form, { simulateError = false } = {}) {
    return request(`/feedback${simulateError ? '?fail=1' : ''}`, { method: 'POST', body: form });
}
