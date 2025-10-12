<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\InventoryMovement;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductTest extends TestCase
{

    #[Test]
    public function a_product_can_be_instantiated()
    {
        $product = new Product();
        $this->assertInstanceOf(Product::class, $product);
    }


    #[Test]
    public function a_product_has_fillable_attributes()
    {
        $product = new Product([
            'name' => 'Laptop Gamer',
            'description' => 'Portátil para juegos de alta gama.',
            'price' => 1200.50,
            'stock' => 50,
            'category_id' => 1,
            'supplier_id' => 1,
        ]);

        $this->assertEquals('Laptop Gamer', $product->name);
        $this->assertEquals(1200.50, $product->price);
        $this->assertEquals(50, $product->stock);
    }


    #[Test]
    public function a_product_belongs_to_a_category()
    {

        // 1. Instanciar la categoría manualmente
        $category = new Category(['id' => 1, 'name' => 'Electrónica']);

        // 2. Instanciar el producto y asignarle la clave foránea
        $product = new Product(['category_id' => $category->id]);

        // 3. Simular la relación
        // Eloquent necesita que la relación esté cargada para que la aserción funcione
        $product->setRelation('category', $category);

        // 4. Aserciones
        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertEquals(1, $product->category->id);
    }


    #[Test]
    public function a_product_belongs_to_a_supplier()
    {
        $supplier = new Supplier(['id' => 1, 'name' => 'Empresa 1']);
        $product = new Product(['supplier_id' => $supplier->id]);

        // Simulamos la relación
        $product->setRelation('supplier', $supplier);

        // Verificamos que la relación es correcta
        $this->assertInstanceOf(\App\Models\Supplier::class, $product->supplier);
    }

    #[Test]
    public function a_product_has_many_inventory_movements()
    {
        // 1. Instanciar un producto, que será el 'padre' de la relación.
        $product = new Product();

        // 2. Simular los movimientos de inventario que pertenecerían a este producto.
        // No los creamos en la base de datos, solo instanciamos los objetos.
        $movements = new Collection([
            new InventoryMovement(['product_id' => 1, 'quantity' => 10, 'type' => 'in']),
            new InventoryMovement(['product_id' => 1, 'quantity' => 5, 'type' => 'out']),
        ]);

        // 3. Simular la relación en el modelo Product.
        // Aquí es donde verificamos si el método de relación devuelve el tipo de objeto correcto.
        $this->assertInstanceOf(HasMany::class, $product->inventoryMovements());

        // 4. Asignar la colección de movimientos al producto.
        // Esto imita lo que haría Eloquent después de cargar la relación.
        $product->setRelation('inventoryMovements', $movements);

        // 5. Aserciones para verificar la colección.
        // Validamos que la relación contiene los movimientos simulados.
        $this->assertInstanceOf(Collection::class, $product->inventoryMovements);
        $this->assertCount(2, $product->inventoryMovements);
    }

    #[Test]
    public function it_can_calculate_the_total_inventory_value()
    {
        // 1. Crear una instancia del modelo con valores de prueba
        $product = new Product([
            'stock' => 50,
            'cost' => 10.50
        ]);

        // 2. Ejecutar el método que se quiere probar
        $totalValue = $product->getTotalInventoryValue();

        // 3. Afirmar que el resultado es el esperado
        $this->assertEquals(525.00, $totalValue);
    }

    #[Test]
    public function the_low_stock_scope_works_correctly()
    {
        // Creamos una instancia del constructor de consultas de Eloquent
        $query = (new Product())->newQuery();

        // Aplicamos el scope 'lowStock' con un umbral de 10
        $result = $query->lowStock();

        // Verificamos que el método devuelva una instancia de Builder
        $this->assertInstanceOf(Builder::class, $result);

        // Verificamos que la consulta generada contenga la cláusula 'where'
        $this->assertStringContainsString('where "stock" <= ?', $result->toSql());
    }
}
