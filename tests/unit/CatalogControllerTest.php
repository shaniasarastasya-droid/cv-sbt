<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class CatalogControllerTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate = true;
    protected $namespace = 'App';
    protected $seed = \App\Database\Seeds\AppSeeder::class;

    public function testCatalogPageLoads(): void
    {
        $result = $this->get('/products');
        $result->assertStatus(200);
        $result->assertSee('Katalog Produk');
    }

    public function testCatalogPageShowsProducts(): void
    {
        $result = $this->get('/products');
        $result->assertStatus(200);
        $result->assertSee('Wire Mesh');
    }

    public function testCatalogFilterByCategory(): void
    {
        $result = $this->get('/products?category=Wire%20Mesh');
        $result->assertStatus(200);
        $result->assertSee('Wire Mesh');
    }

    public function testCatalogSearch(): void
    {
        $result = $this->get('/products?search=V-Clamp');
        $result->assertStatus(200);
        $result->assertSee('V-Clamp');
    }

    public function testProductDetailPage(): void
    {
        $result = $this->get('/products/1');
        $result->assertStatus(200);
    }
}
