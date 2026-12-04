import { useAuth } from '../context/AuthContext.jsx';
import { Navigate, Outlet, useLocation } from 'react-router-dom';

// Це лише зручність інтерфейсу, а не захист даних: перевірку на клієнті можна обійти
export function ProtectedRoute({ role }) {
    const { user, loading } = useAuth();
    const location = useLocation();

    if (loading) return <p>Перевірка сеансу…</p>;
    if (!user) {
        return <Navigate to="/login" replace state={{ from: location }} />;
    }
    if (role && user.role !== role) {
        return <Navigate to="/" replace />;
    }
    return <Outlet />;
}
