<?php

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AuthControllerTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate = true;
    protected $namespace = 'App';
    protected $seed = \App\Database\Seeds\AppSeeder::class;

    public function testLoginPageLoads(): void
    {
        $result = $this->get('/login');
        $result->assertStatus(200);
        $result->assertSee('Login');
    }

    public function testRegisterPageLoads(): void
    {
        $result = $this->get('/register');
        $result->assertStatus(200);
        $result->assertSee('Daftar');
    }

    public function testLoginWithValidCredentials(): void
    {
        $result = $this->post('/login', [
            'email'    => 'admin@cvsbt.com',
            'password' => 'admin123',
        ]);

        $result->assertStatus(302);
        $this->assertNotNull(session()->get('isLoggedIn'));
        $this->assertSame('admin', session()->get('user_type'));
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $result = $this->post('/login', [
            'email'    => 'admin@cvsbt.com',
            'password' => 'wrongpassword',
        ]);

        $result->assertStatus(302);
        $this->assertNull(session()->get('isLoggedIn'));
    }
}
