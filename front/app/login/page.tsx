"use client";

import { useState } from "react";
import api from "@/lib/api";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Loader2 } from "lucide-react";
import { useRouter } from "next/navigation";

export default function LoginPage() {
    const [tasks, setTasks] = useState<any[]>([]);
    const [email, setEmail] = useState("");
    const [errorMessage, setErrorMessage] = useState("");
    const [password, setPassword] = useState("");
    const [loading, setLoading] = useState(false);
    const router = useRouter();



    const handleLogin = async () => {

        if (!email.trim() || !password.trim()) {
            setErrorMessage("Email e senha são obrigatórios");
            return;
        }

        setLoading(true);
        try {
            const res = await api.post("login", { email, password });

            router.push("/home");
        } catch (error: any) {
            // Axios coloca a resposta do Laravel em error.response.data
            if (error.response && error.response.data && error.response.data.message) {
                setErrorMessage(error.response.data.message);
            } else {
                setErrorMessage("Erro ao fazer login");
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <main className="flex items-center justify-center min-h-screen bg-gray-50 p-6">
            <Card className="w-full max-w-sm shadow-lg">
                <CardContent className="p-6">
                    <h1 className="text-xl font-semibold text-center mb-4">Login</h1>
                    <form id="login-form">
                        <Input
                            className="mt-2 mb-3"
                            placeholder="Email"
                            onChange={(e) => setEmail(e.target.value)}
                            type="email"
                            disabled={loading}
                            required
                        />
                        <Input
                            className="mt-2 mb-4"
                            placeholder="Senha"
                            type="password"
                            onChange={(e) => setPassword(e.target.value)}
                            disabled={loading}
                            required
                        />
                        {errorMessage && <p className="text-red-500 mb-4">{errorMessage}</p>}

                        <Button
                            className="w-full"
                            onClick={() => handleLogin()}
                            disabled={loading}
                        >
                            {loading ? (
                                <>
                                    <Loader2 className="h-4 w-4 mr-2 animate-spin" />
                                    Entrando...
                                </>
                            ) : (
                                "Entrar"
                            )}
                        </Button>
                    </form>
                </CardContent>
            </Card>

        </main>
    );
}