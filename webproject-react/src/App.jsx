import { AuthProvider } from './context/AuthContext.jsx';
import { Route, Routes } from 'react-router-dom';
import { Layout } from './components/Layout.jsx';
import { ProtectedRoute } from './components/ProtectedRoute.jsx';
import { CatalogPage } from './pages/CatalogPage.jsx';
import { SneakerPage } from './pages/SneakerPage.jsx';
import { RegisterPage } from './pages/RegisterPage.jsx';
import { LoginPage } from './pages/LoginPage.jsx';
import { FavoritesPage } from './pages/FavoritesPage.jsx';
import { AddSneakerPage } from './pages/AddSneakerPage.jsx';
import { NotFoundPage } from './pages/NotFoundPage.jsx';
export default function App() {

    return (
        <AuthProvider>
            <Routes>
                <Route element={<Layout />}>
                    <Route index element={<CatalogPage />} />
                    <Route path="sneakers/:id" element={<SneakerPage />} />
                    <Route path="login" element={<LoginPage />} />
                    <Route path="register" element={<RegisterPage />} />

                    <Route element={<ProtectedRoute />}>
                        <Route path="favorites" element={<FavoritesPage />} />
                        <Route element={<ProtectedRoute role="admin" />}>
                            <Route path="admin/sneakers/new" element={<AddSneakerPage />} />
                        </Route>
                    </Route>

                    <Route path="*" element={<NotFoundPage />} />
                </Route>
            </Routes>
        </AuthProvider>
    );
}
