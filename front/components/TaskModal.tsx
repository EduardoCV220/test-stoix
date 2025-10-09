"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import { Loader2 } from "lucide-react";

export default function TaskModal({ open, onClose, onSaved, task, onLoading }: any) {

    const [localLoading, setLocalLoading] = useState(false);
    const [title, setTitle] = useState("");
    const [description, setDescription] = useState("");

    useEffect(() => {
        if (task) {
            setTitle(task.title);
            setDescription(task.description !== null ? task.description : "");
        } else {
            setTitle("");
            setDescription("");
        }
    }, [task]);

    const handleSave = async () => {
        if (!title.trim()) return;

        try {
            onLoading(true);
            setLocalLoading(true);
            if (task) {
                await api.put(`/update-task/${task.id}`, { title, description });
            } else {
                await api.post("/create-task", { title, description });
            }
            onSaved();
            onClose();
        }
        catch (error) {
            console.error("Erro ao salvar a task:", error);
        }
        finally {
            setLocalLoading(false);
            onLoading(false);
        }
    };

    return (
        <Dialog open={open} onOpenChange={onClose}>
            <DialogContent className="max-w-md">
                <DialogHeader>
                    <DialogTitle>{task ? "Editar Task" : "Cadastrar Task"}</DialogTitle>
                </DialogHeader>

                <div className="flex flex-col gap-3 mt-3">
                    <Input placeholder="Título" value={title} onChange={(e) => setTitle(e.target.value)} />
                    <Input placeholder="Descrição" value={description} onChange={(e) => setDescription(e.target.value)} />

                    <Button
                        onClick={handleSave}
                        disabled={localLoading}
                    >
                        {localLoading ? (
                            <Loader2 className="h-4 w-4 animate-spin" />
                        ) : (
                            task ? "Atualizar" : "Salvar"
                        )}
                    </Button>
                </div>
            </DialogContent>
        </Dialog>
    );
}