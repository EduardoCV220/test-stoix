import axios from "axios";

const api = axios.create({
    baseURL: "http://localhost:80",
    withCredentials: true, // necessário para cookies
});

// Interceptor para garantir CSRF
api.interceptors.request.use(async (config) => {
    const method = config.method?.toLowerCase();

    if (["post", "put", "patch", "delete"].includes(method || "")) {
        // Se não existir cookie X-CSRF-TOKEN, busca
        if (typeof document !== "undefined" && !document.cookie.includes("X-CSRF-TOKEN")) {
            const res = await axios.get("http://localhost:80/csrf-token", { withCredentials: true });

            config.headers["X-CSRF-TOKEN"] = res.data.csrf_token;
        }
    }

    return config;
});

export default api;
