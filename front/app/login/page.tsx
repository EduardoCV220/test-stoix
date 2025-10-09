"use client";

import { useState } from "react";
import api from "@/lib/api";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Loader2 } from "lucide-react";

export default function LoginPage() {
    const [tasks, setTasks] = useState<any[]>([]);
    const [user, setUser] = useState("");
    const [password, setPassword] = useState("");
    const [loading, setLoading] = useState(false);

    const fetchTasks = async (id?: string) => {
        setLoading(true);
        try {
            const url = id ? `/task/${id}` : "/tasks";
            const { data } = await api.get(url);
            const tasksData = Array.isArray(data.data) ? data.data : [data.data];
            setTasks(tasksData);
        } catch {
            setTasks([]);
        } finally {
            setLoading(false);
        }
    };

    return (
        <main className="flex items-center justify-center min-h-screen bg-gray-50 p-6">
            <Card className="w-full max-w-sm shadow-lg">
                <CardContent className="p-6">
                    <h1 className="text-xl font-semibold text-center mb-4">Login</h1>

                    <Input
                        className="mt-2 mb-3"
                        placeholder="Usuário"
                        onChange={(e) => setUser(e.target.value)}
                        disabled={loading}
                    />
                    <Input
                        className="mt-2 mb-4"
                        placeholder="Senha"
                        type="password"
                        onChange={(e) => setPassword(e.target.value)}
                        disabled={loading}
                    />

                    <Button
                        className="w-full"
                        onClick={() => fetchTasks()}
                        disabled={loading}
                    >
                        {loading ? (
                            <>
                                <Loader2 className="h-4 w-4 mr-2 animate-spin" />
                                Buscando...
                            </>
                        ) : (
                            "Entrar"
                        )}
                    </Button>
                </CardContent>
            </Card>
        </main>
    );
}