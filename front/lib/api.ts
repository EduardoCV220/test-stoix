import axios from "axios";

const api = axios.create({
    baseURL: "http://localhost:80",
    withCredentials: true,
    headers: {
        Accept: "application/json",
    },
});

// Lê o cookie XSRF-TOKEN
function getCookie(name: string) {
    const match = document.cookie.match(
        new RegExp("(^| )" + name + "=([^;]+)")
    );
    return match ? decodeURIComponent(match[2]) : null; // 🔥 Aqui é o segredo
}

// Interceptor CSRF
api.interceptors.request.use(async (config) => {
    const method = config.method?.toLowerCase();

    if (["post", "put", "patch", "delete"].includes(method || "")) {
        let token = getCookie("XSRF-TOKEN");

        // Se não existe token ainda, busca
        if (!token) {
            await axios.get("http://localhost:80/sanctum/csrf-cookie", {
                withCredentials: true,
            });

            token = getCookie("XSRF-TOKEN");
        }

        // Se tiver token, adiciona no header
        if (token) {
            config.headers["X-XSRF-TOKEN"] = token;
        } else {
            console.warn("⚠️ CSRF token não encontrado.");
        }
    }

    return config;
});

export default api;
