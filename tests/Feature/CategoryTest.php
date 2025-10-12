<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_category_can_be_created_and_stored_in_the_database()
    {
        // 1. Crear el producto
        $categoryData = [
            'name' => 'Laptop Gamer',
            'description' => 'Un potente portátil para videojuegos.',
        ];

        $category = Category::create($categoryData);

        // 2. Comprobar la inserción
        // Usamos el helper de Laravel `assertDatabaseHas` para verificar si el registro existe
        $this->assertDatabaseHas('categories', [
            'name' => 'Laptop Gamer',
            'description' => 'Un potente portátil para videojuegos.',
        ]);

        // También podemos verificar que el objeto devuelto por `create` no sea nulo
        $this->assertNotNull($category);
    }

    /** @test */
    /* public function a_category_name_must_be_unique()
    {
        // 1. Crear la primera categoría exitosamente
        Category::create([
            'name' => 'Laptop Gamer',
            'description' => 'Un potente portátil para videojuegos.',
        ]);

        // 2. Intentar crear una segunda categoría con el mismo nombre
        $this->expectException(\Illuminate\Database\QueryException::class);

        Category::create([
            'name' => 'Laptop Gamer', // Mismo nombre
            'description' => 'Descripción diferente.',
        ]);
    }*/
}
