<?php

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class UserModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $namespace = 'App';
    protected $seed = \App\Database\Seeds\AppSeeder::class;

    public function testFindByEmail(): void
    {
        $model = new UserModel();
        $user = $model->findByEmail('admin@cvsbt.com');

        $this->assertNotNull($user);
        $this->assertSame('admin@cvsbt.com', $user->email);
        $this->assertSame('admin', $user->user_type);
    }

    public function testFindByEmailNotFound(): void
    {
        $model = new UserModel();
        $user = $model->findByEmail('nonexistent@example.com');

        $this->assertNull($user);
    }

    public function testCreateUser(): void
    {
        $model = new UserModel();
        $id = $model->insert([
            'email'         => 'test@example.com',
            'password_hash' => password_hash('test123', PASSWORD_BCRYPT),
            'full_name'     => 'Test User',
            'phone_number'  => '08123456789',
            'user_type'     => 'individual',
            'status'        => 'active',
        ]);

        $this->assertIsNumeric($id);

        $user = $model->find($id);
        $this->assertNotNull($user);
        $this->assertSame('test@example.com', $user->email);
        $this->assertTrue(password_verify('test123', $user->password_hash));
    }

    public function testEmailMustBeUnique(): void
    {
        $model = new UserModel();
        $result = $model->insert([
            'email'         => 'admin@cvsbt.com',
            'password_hash' => 'hash',
            'full_name'     => 'Duplicate',
            'user_type'     => 'individual',
        ]);

        $this->assertFalse($result);
        $this->assertNotEmpty($model->errors());
    }

    public function testFindActiveByEmail(): void
    {
        $model = new UserModel();
        $user = $model->findActiveByEmail('admin@cvsbt.com');

        $this->assertNotNull($user);
        $this->assertSame('active', $user->status);
    }
}
