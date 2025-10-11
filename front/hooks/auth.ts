"use client";

import { useState, useEffect } from "react";
import api from "@/lib/api";
import { useRouter } from "next/navigation";

export function useAuth(redirectIfUnauthenticated: boolean = true) {
    const router = useRouter();
    const [usrLoading, setLoading] = useState(true);
    const [user, setUser] = useState<any>(null);

    useEffect(() => {
        const fetchUser = async () => {
            try {
                const res = await api.get("/user"); // rota Laravel que retorna usuário logado
                setUser(res.data);
            } catch (err) {
                setUser(null);
                if (redirectIfUnauthenticated) router.push("/login");
            } finally {
                setLoading(false);
            }
        };

        fetchUser();
    }, []);

    return { user, usrLoading }
}