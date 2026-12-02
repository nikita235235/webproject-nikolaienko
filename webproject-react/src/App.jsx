import { useState } from 'react';
import { Route, Routes } from 'react-router-dom';
import { Layout } from './components/Layout.jsx';
import { ProtectedRoute } from './components/ProtectedRoute.jsx';
import { CatalogPage } from './pages/CatalogPage.jsx';
import { SneakerPage } from './pages/SneakerPage.jsx';
import { LoginPage } from './pages/LoginPage.jsx';
import { FavoritesPage } from './pages/FavoritesPage.jsx';
import { AddSneakerPage } from './pages/AddSneakerPage.jsx';
import { NotFoundPage } from './pages/NotFoundPage.jsx';
import { sneakers } from './data/sneakers.js';
import { brands } from './data/brands.js';
import { Store } from './services/store.js';

// Дані поки що беремо з масиву-заглушки через Store з ПР5
const store = new Store(sneakers, brands);

export default function App() {
    // Користувач-заглушка: null (гість) або { name, role }
    const [user, setUser] = useState(null);

    return (
        <Routes>
            <Route element={<Layout user={user} onLogout={() => setUser(null)} />}>
                <Route index element={<CatalogPage store={store} brands={brands} />} />
                <Route path="sneakers/:id" element={<SneakerPage store={store} />} />
                <Route path="login" element={<LoginPage onLogin={setUser} />} />

                <Route element={<ProtectedRoute user={user} />}>
                    <Route path="favorites" element={<FavoritesPage user={user} />} />
                    <Route element={<ProtectedRoute user={user} role="admin" />}>
                        <Route path="admin/sneakers/new" element={<AddSneakerPage />} />
                    </Route>
                </Route>

                <Route path="*" element={<NotFoundPage />} />
            </Route>
        </Routes>
    );
}
