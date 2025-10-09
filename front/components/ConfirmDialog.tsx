"use client";

import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";

export default function ConfirmDialog({ open, onClose, onConfirm, message }: any) {
    return (
        <Dialog open={open} onOpenChange={onClose}>
            <DialogContent className="max-w-sm">
                <DialogHeader>
                    <DialogTitle>Confirmação</DialogTitle>
                </DialogHeader>
                <p className="my-3">{message}</p>
                <div className="flex justify-end gap-2">
                    <Button variant="secondary" onClick={onClose}>Cancelar</Button>
                    <Button variant="destructive" onClick={onConfirm}>Confirmar</Button>
                </div>
            </DialogContent>
        </Dialog>
    );
}