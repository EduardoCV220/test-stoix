import { redirect } from "next/dist/client/components/navigation";
import Image from "next/image";
import api from "@/lib/api";

export default async function Home() {
  redirect("/login");
}

