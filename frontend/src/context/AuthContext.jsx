import {
    createContext,
    useCallback,
    useContext,
    useEffect,
    useState,
} from "react";

import authService from "../services/authService";

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    // Restore the authenticated session after a browser refresh.
    useEffect(() => {
        const restoreSession = async () => {
            const token = localStorage.getItem("nexa_token");

            if (!token) {
                setLoading(false);
                return;
            }

            try {
                const data = await authService.getCurrentUser();
                setUser(data.user ?? data);
            } catch (error) {
                localStorage.removeItem("nexa_token");
                setUser(null);
            } finally {
                setLoading(false);
            }
        };
        restoreSession();
    }, []);

    // Login using Laravel Sanctum.
    const login = useCallback(async (credentials) => {
        const data = await authService.login(credentials);

        if (!data.token || !data.user) {
            throw new Error("Invalid login response from server.");
        }

        localStorage.setItem("nexa_token", data.token);
        setUser(data.user);

        return data;
    }, []);

    // Logout and revoke the current Sanctum token.
    const logout = useCallback(async () => {
        try {
            if (localStorage.getItem("nexa_token")) {
                await authService.logout();
            }
        } finally {
            localStorage.removeItem("nexa_token");
            setUser(null);
        }
    }, []);

    const value = {
        user,
        loading,
        isAuthenticated: Boolean(user),
        isAdmin: user?.role === "admin",
        isStaff: user?.role === "staff",
        login,
        logout,
    };

    return (
        <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
    );
}

export function useAuth() {
    const context = useContext(AuthContext);

    if (!context) {
        throw new Error("useAuth must be used inside AuthProvider.");
    }

    return context;
}
