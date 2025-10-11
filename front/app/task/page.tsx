"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";
import TaskModal from "@/components/TaskModal";
import ConfirmDialog from "@/components/ConfirmDialog";
import Menu from "@/components/menu";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Pencil, Trash2, Check, Loader2 } from "lucide-react";
import { useAuth } from "@/hooks/auth";

export default function TasksPage() {

    const { user, usrLoading } = useAuth();

    useEffect(() => {
        if (user) {
            // só roda quando user existe
        }
    }, [user]);


    
    if (usrLoading) return <p>Carregando...</p>;
    if (!user) return null; // redirecionamento já acontece no hook

    const [tasks, setTasks] = useState<any[]>([]);
    const [searchId, setSearchId] = useState("");
    const [modalOpen, setModalOpen] = useState(false);
    const [editTask, setEditTask] = useState<any | null>(null);
    const [confirmDelete, setConfirmDelete] = useState<any | null>(null);
    const [loading, setLoading] = useState(false);
    const [actionLoading, setActionLoading] = useState<number | null>(null);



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

    const handleDelete = async (id: number) => {
        setActionLoading(id);
        try {
            await api.delete(`/delete-task/${id}`);
            await fetchTasks();
        } finally {
            setActionLoading(null);
        }
    };

    const handleComplete = async (id: number) => {
        setActionLoading(id);
        try {
            await api.patch(`/task/${id}/complete`);
            await fetchTasks();
        } finally {
            setActionLoading(null);
        }
    };

    useEffect(() => {
        fetchTasks();
    }, []);

    return (
        <main className="">
            <Menu />
            <div className="p-6 space-y-4">
                <h1 className="text-2xl font-bold">Tasks</h1>

                <div className="flex gap-2">
                    <Input
                        placeholder="Buscar por ID..."
                        value={searchId}
                        onChange={(e) => setSearchId(e.target.value)}
                        disabled={loading}
                    />
                    <Button
                        onClick={() => fetchTasks(searchId)}
                        disabled={loading}
                    >
                        {loading ? (
                            <>
                                <Loader2 className="h-4 w-4 mr-2 animate-spin" />
                                Buscando...
                            </>
                        ) : (
                            "Buscar"
                        )}
                    </Button>
                    <Button
                        onClick={() => { setEditTask(null); setModalOpen(true); }}
                        disabled={loading}
                    >
                        Cadastrar
                    </Button>
                </div>

                <Card className="mt-4">
                    <CardContent>
                        {loading ? (
                            <div className="flex items-center justify-center py-10 text-gray-500">
                                <Loader2 className="h-5 w-5 mr-2 animate-spin" />
                                Carregando tarefas...
                            </div>
                        ) : tasks.length === 0 ? (
                            <p className="text-center py-6 text-gray-500">Nenhuma tarefa encontrada.</p>
                        ) : (
                            <table className="w-full text-sm border-collapse">
                                <thead>
                                    <tr className="border-b">
                                        <th className="text-left p-2">ID</th>
                                        <th className="text-left p-2">Título</th>
                                        <th className="text-left p-2">Descrição</th>
                                        <th className="text-left p-2">Status</th>
                                        <th className="p-2 text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {tasks.map((task) => (
                                        <tr key={task.id} className="border-b">
                                            <td className="p-2">{task.id}</td>
                                            <td className="p-2">{task.title}</td>
                                            <td className="p-2">{task.description}</td>
                                            <td className="p-2">
                                                {task.isCompleted ? "✅ Concluída" : "⏳ Pendente"}
                                            </td>
                                            <td className="p-2 flex justify-center gap-2">
                                                <Button
                                                    size="icon"
                                                    variant="secondary"
                                                    onClick={() => { setEditTask(task); setModalOpen(true); }}
                                                    className="bg-blue-700 hover:bg-blue-800 text-white"
                                                    disabled={!!actionLoading}
                                                >
                                                    <Pencil className="h-4 w-4" />
                                                </Button>

                                                <Button
                                                    size="icon"
                                                    variant="destructive"
                                                    onClick={() => setConfirmDelete(task)}
                                                    disabled={actionLoading === task.id}
                                                >
                                                    {actionLoading === task.id ? (
                                                        <Loader2 className="h-4 w-4 animate-spin" />
                                                    ) : (
                                                        <Trash2 className="h-4 w-4" />
                                                    )}
                                                </Button>

                                                {!task.isCompleted && (
                                                    <Button
                                                        size="icon"
                                                        variant="secondary"
                                                        onClick={() => handleComplete(task.id)}
                                                        className="bg-green-600 hover:bg-green-700 text-white"
                                                        disabled={actionLoading === task.id}
                                                    >
                                                        {actionLoading === task.id ? (
                                                            <Loader2 className="h-4 w-4 animate-spin" />
                                                        ) : (
                                                            <Check className="h-4 w-4" />
                                                        )}
                                                    </Button>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        )}
                    </CardContent>
                </Card>

                <TaskModal
                    open={modalOpen}
                    onClose={() => setModalOpen(false)}
                    onSaved={() => fetchTasks()}
                    task={editTask}
                    onLoading={setLoading}
                />

                <ConfirmDialog
                    open={!!confirmDelete}
                    onClose={() => setConfirmDelete(null)}
                    onConfirm={() => {
                        handleDelete(confirmDelete.id);
                        setConfirmDelete(null);
                    }}
                    message={`Deseja realmente excluir a tarefa "${confirmDelete?.title}"?`}
                />
            </div>
        </main >
    );
}
