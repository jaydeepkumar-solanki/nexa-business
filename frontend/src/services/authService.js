import api from "./api";

const authService = {
    async login(credentials) {
        const response = await api.post("/login", credentials);
        return response.data;
    },

    async register(userData) {
        const response = await api.post("/register", userData);
        return response.data;
    },

    async logout() {
        const response = await api.post("/logout");
        return response.data;
    },

    async getCurrentUser() {
        const response = await api.get("/user");
        return response.data;
    },
};
export default authService;
