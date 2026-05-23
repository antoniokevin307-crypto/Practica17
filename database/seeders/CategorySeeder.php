<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'nombre' => 'Ficción',
                'descripcion' => 'Libros narrativos sobre historias imaginarias, novelas, cuentos y relatos creativos.',
            ],
            [
                'nombre' => 'Ciencia y Tecnología',
                'descripcion' => 'Libros informativos sobre avances científicos, informática, ingeniería y programación.',
            ],
            [
                'nombre' => 'Historia y Biografías',
                'descripcion' => 'Relatos de eventos históricos reales y vidas de personajes influyentes a lo largo del tiempo.',
            ],
            [
                'nombre' => 'Desarrollo Personal y Finanzas',
                'descripcion' => 'Guías de autoayuda, crecimiento individual, finanzas personales y superación.',
            ],
            [
                'nombre' => 'Arte y Poesía',
                'descripcion' => 'Colección de poemas, libros de diseño, fotografía, música y expresiones artísticas.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
