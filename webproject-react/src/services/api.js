import { Sneaker } from '../models/Sneaker.js';

const BASE_URL = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/$/, '');

let csrfToken = '';

export class HttpError extends Error {
    constructor(status, statusText, fields = {}) {
        super(`HTTP ${status}: ${statusText}`);
        this.name = 'HttpError';
        this.status = status;
        this.fields = fields;
        this.userMessage = statusText;
    }
}

async function request(path, { signal, method = 'GET', body } = {}) {
    const headers = {};
    if (body !== undefined) headers['Content-Type'] = 'application/json';
    if (csrfToken && method !== 'GET') headers['X-CSRF-Token'] = csrfToken;
    const response = await fetch(`${BASE_URL}${path}`, {
        signal, method, credentials: 'include', headers,
        ...(body !== undefined ? { body: JSON.stringify(body) } : {}),
    });
    const payload = response.status === 204 ? null : await response.json().catch(() => null);
    if (!response.ok) throw new HttpError(response.status, payload?.error?.message ?? response.statusText, payload?.error?.fields ?? {});
    if (payload?.csrf) csrfToken = payload.csrf;
    return payload;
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

export async function registerUser(form) { return request('/auth/register', {method:'POST',body:form}); }
export async function loginUser(form) { return (await request('/auth/login',{method:'POST',body:form})).data; }
export async function getMe(options) { return (await request('/auth/me',options)).data; }
export async function logoutUser() { await request('/auth/logout',{method:'POST'}); csrfToken = ''; }
export async function createSneaker(form) { return (await request('/sneakers',{method:'POST',body:form})).data; }
export async function deleteSneaker(id) { return request(`/sneakers/${id}`,{method:'DELETE'}); }
export async function getBrands(options) { return (await request('/brands',options)).data; }
