# Sistema de Biblioteca Digital (Laravel + Vue.js)

Esta es una aplicación web interactiva y moderna para la gestión de libros organizada por categorías, desarrollada utilizando **Laravel 9** (PHP), **Eloquent ORM**, **SQLite** para la base de datos y **Vue.js 3** en el frontend.

La aplicación presenta un diseño premium personalizado con glassmorphism, efectos de hover suaves, un dashboard de estadísticas, filtros instantáneos por categorías y un buscador en tiempo real, además de un sistema dinámico de notificaciones (toasts).

---

## Características Principales

1. **Backend (Laravel + Eloquent)**:
   - Rutas API en `routes/api.php` para operaciones CRUD y listado de entidades.
   - Relación de uno a muchos (`hasMany` / `belongsTo`) establecida mediante Eloquent ORM entre los modelos `Category` y `Book`.
   - Seeders incluidos para precargar categorías realistas.
   - Validación robusta de datos de entrada y gestión para la carga física de imágenes de portada.

2. **Frontend (Vue.js 3 + Custom CSS)**:
   - Single Page Interface (SPA) montada en una sola vista Blade.
   - Componentes reactivos separados:
     - `BookList.vue`: Visualización en cuadrícula responsiva, buscador en tiempo real, filtro por pestañas de categorías, estadísticas dinámicas y vista en estado vacío.
     - `BookForm.vue`: Formulario en modal con validaciones del lado del servidor y previsualización en tiempo real de la imagen de portada.
   - Diseño UI moderno y exclusivo (sin Tailwind puro o Bootstrap sin tocar), utilizando variables CSS personalizadas con soporte completo para la interfaz.

---

## Requisitos Previos

- **PHP**: `>= 8.0.2` (PHP 8.0.30 es totalmente compatible)
- **Composer**: Para manejar las dependencias de Laravel.
- **Node.js**: Para compilar los recursos del frontend.
- **Extensión SQLite de PHP** habilitada (`pdo_sqlite` y `sqlite3`).

---

## Pasos para la Configuración

Sigue estos pasos en la terminal para configurar y ejecutar la aplicación desde cero:

### 1. Clonar o descargar el repositorio
Asegúrate de estar en el directorio raíz del proyecto:
```powershell
cd "e:\CICLO V\Programación Computacional IV\Practica 17"
```

### 2. Instalar dependencias del Backend (Composer)
Instala los paquetes de PHP requeridos por Laravel:
```bash
composer install
```

### 3. Configurar el archivo de entorno (.env)
Si el archivo `.env` no existe, cópialo desde el archivo de ejemplo:
```powershell
copy .env.example .env
```
*(Nota: El instalador ya configuró la base de datos en `.env` para usar SQLite con `DB_CONNECTION=sqlite`).*

### 4. Generar la clave de la aplicación
Genera la clave única de encriptación de Laravel:
```bash
php artisan key:generate
```

### 5. Crear la Base de Datos SQLite
Asegúrate de que el archivo de base de datos SQLite esté creado en la carpeta `database`:
```powershell
# En PowerShell:
New-Item -Path "database/database.sqlite" -ItemType "file" -Force
```

### 6. Ejecutar las Migraciones y Seeders
Crea las tablas en la base de datos e inserta las categorías iniciales predeterminadas:
```bash
php artisan migrate --seed
```

### 7. Vincular el almacenamiento público (Storage Link)
Crea el enlace simbólico para que las portadas subidas por los usuarios sean accesibles desde el navegador web:
```bash
php artisan storage:link
```

### 8. Instalar y compilar dependencias del Frontend (npm)
Instala los paquetes de Node y compila los archivos JS/CSS mediante Laravel Mix:
```bash
# Instalar dependencias
npm install

# Compilar para entorno de desarrollo (una sola vez)
npm run dev

# Compilar para entorno de producción (optimizado)
npm run prod
```

---

## Ejecutar la Aplicación

Para utilizar la aplicación de forma local, debes iniciar tanto el servidor backend de PHP como el compilador en segundo plano (si deseas hacer cambios rápidos):

1. **Iniciar el servidor de Laravel**:
   ```bash
   php artisan serve
   ```
   La aplicación estará disponible por defecto en: [http://127.0.0.1:8000](http://127.0.0.1:8000).

2. **Ver la consola de desarrollo (Opcional)**:
   Si vas a editar componentes del frontend y quieres que se compilen automáticamente:
   ```bash
   npm run watch
   ```

---

## Estructura de la Base de Datos

El sistema utiliza **SQLite** y consta de dos tablas principales relacionadas en una relación de uno a muchos (una categoría contiene muchos libros y un libro pertenece a una única categoría).

### 1. Tabla: `categories`
Almacena las clasificaciones de los libros.

| Campo | Tipo de Dato | Atributos | Descripción |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | Primary Key, Auto-increment | Identificador único de la categoría. |
| `nombre` | `VARCHAR(255)` | `NOT NULL` | Nombre descriptivo (ej. Ficción). |
| `descripcion` | `TEXT` | `NULL` | Detalle o descripción de la categoría. |
| `created_at` | `TIMESTAMP` | `NULL` | Fecha y hora de creación del registro. |
| `updated_at` | `TIMESTAMP` | `NULL` | Fecha y hora de última modificación. |

### 2. Tabla: `books`
Almacena los registros de los libros vinculados a sus categorías.

| Campo | Tipo de Dato | Atributos | Descripción |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | Primary Key, Auto-increment | Identificador único del libro. |
| `nombre` | `VARCHAR(255)` | `NOT NULL` | Título del libro. |
| `autor` | `VARCHAR(255)` | `NOT NULL` | Nombre del autor. |
| `editorial` | `VARCHAR(255)` | `NOT NULL` | Editorial de publicación. |
| `edicion` | `VARCHAR(255)` | `NOT NULL` | Edición del libro (ej. Primera Edición). |
| `fecha_lanzamiento` | `DATE` | `NOT NULL` | Fecha de lanzamiento original. |
| `imagen_portada` | `VARCHAR(255)` | `NULL` | Ruta pública de la imagen de portada. |
| `categoria_id` | `BIGINT (unsigned)` | Foreign Key, `NOT NULL` | Referencia al `id` de la tabla `categories`. |
| `created_at` | `TIMESTAMP` | `NULL` | Fecha y hora de creación del registro. |
| `updated_at` | `TIMESTAMP` | `NULL` | Fecha y hora de última modificación. |

#### Relación (Eloquent ORM):
*   `books.categoria_id` (Clave Foránea) → `categories.id` (Clave Primaria).
*   **En Laravel**:
    *   El modelo `Category` tiene una relación `hasMany` (tiene muchos) con `Book`.
    *   El modelo `Book` tiene una relación `belongsTo` (pertenece a) con `Category`.

---

## Credenciales y Base de Datos
Las categorías precargadas por defecto son:
- Ficción
- Ciencia y Tecnología
- Historia y Biografías
- Desarrollo Personal y Finanzas
- Arte y Poesía
