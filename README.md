# 🧩 Sistema CRUD - Laravel API + Next.js

Este projeto é composto por dois módulos principais: o **Backend (API)** construído com **Laravel**, rodando em **Docker** e configurado como uma **API RESTful**, e o **Frontend (App)** desenvolvido em **Next.js**, que por enquanto roda **localmente**, fora do Docker. A comunicação entre o frontend e o backend é feita através de **requisições autenticadas com XSRF-TOKEN**, garantindo segurança nas operações CRUD.

## ⚙️ Tecnologias Utilizadas

**Backend (API)**: Laravel 11+, PHP 8.3+, MySQL/MariaDB, Docker + Docker Compose, Laravel Sanctum (para autenticação via XSRF-TOKEN) e Composer.  
**Frontend (App)**: Next.js 14+, TypeScript, Axios, TailwindCSS e ShadCN/UI.

## 🐳 Configuração do Backend (Docker)

### 1️⃣ Pré-requisitos

Ter o **Docker** e o **Docker Compose** instalados. O **Composer** pode ser necessário caso você queira rodar comandos fora do container.

### 2️⃣ Subindo os containers

Execute:

```bash
docker compose up -d --build

docker exec -it laravel_project bash

php artisan key:generate

npm install

npm run dev
```
