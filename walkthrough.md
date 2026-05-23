# Walkthrough - Biblioteca Digital Laravel + Vue.js

This document provides a summary of the implementation details for the digital library application.

## Changes Made

### 1. Database & Eloquent Models

*   **SQLite Database**:
    *   Configured in `.env` (`DB_CONNECTION=sqlite`)
    *   Created local file [database.sqlite](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/database/database.sqlite)
*   **Migrations**:
    *   [2026_05_19_205742_create_categories_table.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/database/migrations/2026_05_19_205742_create_categories_table.php): Sets up categories table with `nombre` and `descripcion`.
    *   [2026_05_19_205752_create_books_table.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/database/migrations/2026_05_19_205752_create_books_table.php): Sets up books table with fields `nombre`, `autor`, `editorial`, `edicion`, `fecha_lanzamiento`, `imagen_portada`, and a foreign key constraint linked to `categories`.
*   **Models**:
    *   [Category.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/app/Models/Category.php): Added fillable attributes and defined the `hasMany` relation to `Book`:
        ```php
        public function books() {
            return $this->hasMany(Book::class, 'categoria_id');
        }
        ```
    *   [Book.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/app/Models/Book.php): Added fillable attributes and defined the `belongsTo` relation to `Category`:
        ```php
        public function category() {
            return $this->belongsTo(Category::class, 'categoria_id');
        }
        ```
*   **Seeding**:
    *   [CategorySeeder.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/database/seeders/CategorySeeder.php): Populates 5 standard book categories: "Ficción", "Ciencia y Tecnología", "Historia y Biografías", "Desarrollo Personal y Finanzas", "Arte y Poesía".
    *   Registered in [DatabaseSeeder.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/database/seeders/DatabaseSeeder.php).

### 2. Backend Logic (API Controllers & Routes)

*   **API Routes**: Added in [api.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/routes/api.php):
    *   `GET /api/categories`: Fetches all categories.
    *   `GET /api/books`: Fetches all books (with category preloaded via Eloquent `with('category')`).
    *   `POST /api/books`: Stores a new book.
*   **Controllers**:
    *   [CategoryController.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/app/Http/Controllers/CategoryController.php): Returns all categories as a JSON payload.
    *   [BookController.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/app/Http/Controllers/BookController.php):
        *   Retrieves all books ordered by newest.
        *   Validates input constraints.
        *   Handles image upload (renames, stores in public disk `covers/` path, and maps to `/storage/covers/...`).
        *   Returns JSON responses with standard status codes (`201` for creations, `422` for validation errors).

### 3. Frontend App (Vue.js 3 + Custom CSS)

*   **Entry Blade View**:
    *   [welcome.blade.php](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/resources/views/welcome.blade.php): Modern HTML shell mounting the Vue container `<div id="app"></div>` and importing compiled assets using Laravel Mix.
*   **Vite/Webpack Mix Setup**:
    *   [webpack.mix.js](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/webpack.mix.js): Bundles JS assets, compiles Vue single-file components, compiles CSS, and disabled the ProgressPlugin output options to prevent Node.js version conflicts.
*   **Root component**:
    *   [App.vue](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/resources/js/App.vue): Contains the master page container, brand title, modal controls, global books array, and the interactive toast notification overlay.
*   **Sub-components**:
    *   [BookList.vue](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/resources/js/components/BookList.vue): Renders a beautiful visual summary of items, instant client-side searches on title/author, category tabs filters, statistics count, fallback layout cards, and empty state cards.
    *   [BookForm.vue](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/resources/js/components/BookForm.vue): A detailed form inside a responsive modal overlay. Includes category option selections, image uploader with preview window, server-side validated error alerts, and a loading spinner button.
*   **Premium Stylesheet**:
    *   [app.css](file:///e:/CICLO%20V/Programaci%C3%B3n%20Computacional%20IV/Practica%2017/resources/css/app.css): A premium design system with modern Indigo/Violet styling, glassmorphism blur variables, smooth fade-in animations, responsive flex/grid wrappers, card translations, and animated form states.

---

## Verification & Build Results

1.  **Database Migration & Seeding**:
    *   Ran successfully using `php artisan migrate --seed`.
    *   Created `database.sqlite` database structure.
2.  **Asset Compilation**:
    *   Built successfully using `npm run development`.
    *   Generated standard assets:
        *   `/js/app.js` (1.38 MiB)
        *   `css/app.css` (17.6 KiB)
3.  **Routes Verification**:
    *   Verified using `php artisan route:list`. All target api paths are operational.
4.  **Syntax Health**:
    *   Verified using `php -l`. Clean structure, zero syntax errors.
