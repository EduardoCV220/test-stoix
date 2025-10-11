"use client";

import { useState } from "react";
import api from "@/lib/api";
import { useAuth } from "@/hooks/auth";
import Menu from "@/components/menu";

export default function HomePage() {

    const { user, usrLoading } = useAuth();

    if (usrLoading) return <p>Carregando...</p>;
    if (!user) return null; // redirecionamento já acontece no hook

    return (

        <main className="">
            <Menu />
            <div className="flex items-center justify-center min-h-screen bg-gray-50 p-6">
                <h1>Home Page</h1>
            </div>
        </main>
    );
}