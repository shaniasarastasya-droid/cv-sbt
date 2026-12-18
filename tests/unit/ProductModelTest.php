<?php

use App\Models\ProductModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ProductModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $namespace = 'App';
    protected $seed = \App\Database\Seeds\AppSeeder::class;

    public function testFindActive(): void
    {
        $model = new ProductModel();
        $products = $model->findActive();

        $this->assertNotEmpty($products);
    }

    public function testFindByCategory(): void
    {
        $model = new ProductModel();
        $products = $model->findByCategory('Wire Mesh');

        $this->assertNotEmpty($products);
        foreach ($products as $p) {
            $this->assertSame('Wire Mesh', $p->category);
        }
    }

    public function testSearch(): void
    {
        $model = new ProductModel();
        $results = $model->search('Wire Mesh');

        $this->assertNotEmpty($results);
    }

    public function testDecreaseStock(): void
    {
        $model = new ProductModel();
        $product = $model->first();

        if ($product && $product->stock_quantity > 0) {
            $originalStock = $product->stock_quantity;
            $result = $model->decreaseStock($product->id, 1);

            $this->assertTrue($result);

            $updated = $model->find($product->id);
            $this->assertSame($originalStock - 1, $updated->stock_quantity);
        } else {
            $this->markTestSkipped('No product with sufficient stock to test.');
        }
    }

    public function testSearchNoResults(): void
    {
        $model = new ProductModel();
        $results = $model->search('XYZNotFound123');

        $this->assertEmpty($results);
    }
}
