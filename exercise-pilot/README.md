# CMS Backend API Challenge

Este proyecto es una API REST para un Sistema de Gestión de Contenidos (CMS) desarrollada en **Laravel 13**, usando **PostgreSQL** y **Laravel Sail (Docker)** para el entorno local.

---

## 🛠️ Decisiones de Arquitectura

* **Patrón Repositorio:** Se separó la lógica de la base de datos de los controladores.
* **Consultas Optimizadas (Eager Loading):** Se usó `with()` al buscar artículos para cargar sus autores y categorías, evitando problemas de rendimiento (consultas N+1).
* **Middleware de Actividad:** Un filtro exclusivo (`EnsureUserIsActive`) bloquea con un `HTTP 403` a los usuarios inactivos antes de que puedan crear o editar artículos.
* **Base de Datos Segura:** Las tablas en la base de datos de PostgreSQL incluyen reglas de unicidad y borrado en cascada (`onDelete('cascade')`).

---

## 📦 Instalación

### 1. Clonar y configurar entorno
```bash
git clone <url-de-tu-repositorio>
cd <nombre-del-directorio>
cp .env.example .env
``` 

### 2. Instalar dependencias (vía Docker)
``` bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php8.3-composer:latest \
    composer install --ignore-platform-reqs
```

### 3. Levantar contenedores y generar clave

``` bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

### 4. Crear tablas y usuarios de prueba
``` bash
./vendor/bin/sail artisan migrate:fresh --seed
```

El proyecto estará escuchando en: http://localhost.

### 🗺️ Endpoints Principales
* POST /api/login -> Login y obtención del Token Bearer.

* POST /api/logout -> Cierre de sesión (Revoca el token).

* apiResource /api/users -> CRUD de usuarios (Solo Admin).

* apiResource /api/categories -> CRUD de categorías (Bloquea el borrado si tiene artículos).

* apiResource /api/articles -> CRUD de artículos (Solo usuarios activos. Autogenera el Slug).

### 🧪 Datos para Pruebas (Seeders)
Usa estos usuarios creados por el semillero para testear en Postman (usar la cabecera Accept: application/json y para el Token Bearer):

* Admin Activo (Acceso Total): admin@cms.com / password123

* Editor Inactivo (Prueba de Bloqueo): editor@cms.com / password123
