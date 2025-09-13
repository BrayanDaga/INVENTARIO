<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\InventoryMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product; // Necesitas el modelo Product para crear un producto de prueba

class InventoryMovementTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_inventoryMovement_can_be_created_and_stored_in_the_database()
    {
        // 1. Configurar los datos de prueba
        // Para crear un movimiento de inventario, primero necesitamos un producto.
        $product = Product::factory()->create([
            'stock' => 50,
        ]);

        // 2. Definir los datos para el nuevo movimiento
        $movementData = [
            'product_id' => $product->id,
            'quantity' => 10,
            'type' => 'in',
        ];

        // 3. Crear el registro en la base de datos
        $movement = InventoryMovement::create($movementData);

        // 4. Realizar las aserciones para verificar la inserción
        // a) Aserción para verificar que el registro existe en la base de datos
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'quantity' => 10,
            'type' => 'in',
        ]);



        // b) Aserción para verificar que la instancia del modelo no es nula
        $this->assertNotNull($movement);

        // c) Aserción para verificar que la cantidad sea la correcta
        $this->assertEquals(10, $movement->quantity);

        // d) Opcional: Verifica que el stock del producto se haya actualizado
        // Si tienes un observador o un evento que maneje la lógica de stock,
        // este test es muy valioso.
        $this->assertEquals(60, $product->fresh()->stock);
    }
}
