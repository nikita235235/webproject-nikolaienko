import { createContext, useContext, useEffect, useState } from 'react';
import { getMe, loginUser, logoutUser } from '../services/api.js';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);
    useEffect(() => {
        const controller = new AbortController();
        getMe({signal:controller.signal})
            .then(current => { if (!controller.signal.aborted) setUser(current); })
            .catch(() => { if (!controller.signal.aborted) setUser(null); })
            .finally(() => { if (!controller.signal.aborted) setLoading(false); });
        return () => controller.abort();
    }, []);
    async function login(form) { const current = await loginUser(form); setUser(current); return current; }
    async function logout() { await logoutUser(); setUser(null); }
    return <AuthContext.Provider value={{ user, loading, login, logout }}>{children}</AuthContext.Provider>;
}
export function useAuth() { return useContext(AuthContext); }
