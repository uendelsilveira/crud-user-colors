<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025
*/

namespace Tests\Models;

use PHPUnit\Framework\TestCase;
use src\Models\Admin;

class AdminTest extends TestCase
{
    private $adminModel;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->adminModel = new Admin();
        
        // Clean up table
        $db = \src\Models\Database::getInstance();
        $db->exec('DELETE FROM admins');
        
        // Reset auto-increment counter
        $db->exec('DELETE FROM sqlite_sequence WHERE name = \'admins\'');
    }
    
    public function testCreate()
    {
        $data = [
            'username' => 'testadmin',
            'email' => 'admin@test.com',
            'password' => 'securepass123'
        ];
        
        $adminId = $this->adminModel->create($data);
        
        $this->assertIsNumeric($adminId);
        $this->assertGreaterThan(0, (int)$adminId);
        
        $admin = $this->adminModel->find($adminId);
        $this->assertEquals('testadmin', $admin['username']);
        $this->assertEquals('admin@test.com', $admin['email']);
    }
    
    public function testPasswordIsHashed()
    {
        $db = \src\Models\Database::getInstance();
        
        $data = [
            'username' => 'testadmin',
            'email' => 'admin@test.com',
            'password' => 'plainpassword'
        ];
        
        $adminId = $this->adminModel->create($data);
        
        // Get the password_hash directly from DB
        $stmt = $db->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([(int)$adminId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Password should not be stored in plain text
        $this->assertNotEquals('plainpassword', $result['password_hash']);
        
        // Password should be a valid bcrypt hash
        $this->assertStringStartsWith('$2y$', $result['password_hash']);
    }
    
    public function testAuthenticateWithValidCredentials()
    {
        $data = [
            'username' => 'testadmin',
            'email' => 'admin@test.com',
            'password' => 'correctpassword'
        ];
        
        $this->adminModel->create($data);
        
        $admin = $this->adminModel->authenticate('admin@test.com', 'correctpassword');
        
        $this->assertNotFalse($admin);
        $this->assertEquals('testadmin', $admin['username']);
        $this->assertEquals('admin@test.com', $admin['email']);
        
        // Password hash should not be in returned data
        $this->assertArrayNotHasKey('password_hash', $admin);
    }
    
    public function testAuthenticateWithInvalidPassword()
    {
        $data = [
            'username' => 'testadmin',
            'email' => 'admin@test.com',
            'password' => 'correctpassword'
        ];
        
        $this->adminModel->create($data);
        
        $admin = $this->adminModel->authenticate('admin@test.com', 'wrongpassword');
        
        $this->assertFalse($admin);
    }
    
    public function testAuthenticateWithNonexistentEmail()
    {
        $admin = $this->adminModel->authenticate('nonexistent@test.com', 'anypassword');
        
        $this->assertFalse($admin);
    }
    
    public function testFindByEmail()
    {
        $data = [
            'username' => 'testadmin',
            'email' => 'admin@test.com',
            'password' => 'password123'
        ];
        
        $this->adminModel->create($data);
        
        $admin = $this->adminModel->findByEmail('admin@test.com');
        
        $this->assertNotFalse($admin);
        $this->assertEquals('testadmin', $admin['username']);
        $this->assertArrayNotHasKey('password_hash', $admin);
    }
    
    public function testAll()
    {
        $this->adminModel->create(['username' => 'admin1', 'email' => 'admin1@test.com', 'password' => 'pass1']);
        $this->adminModel->create(['username' => 'admin2', 'email' => 'admin2@test.com', 'password' => 'pass2']);
        
        $admins = $this->adminModel->all();
        
        $this->assertCount(2, $admins);
        
        // Should not contain password hashes
        foreach ($admins as $admin) {
            $this->assertArrayNotHasKey('password_hash', $admin);
        }
    }
}
