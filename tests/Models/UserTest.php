<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025
*/

namespace Tests\Models;

use PHPUnit\Framework\TestCase;
use src\Models\User;

class UserTest extends TestCase
{
    private $userModel;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->userModel = new User();
        
        // Clean up tables
        $db = \src\Models\Database::getInstance();
        $db->exec('DELETE FROM user_colors');
        $db->exec('DELETE FROM users');
        $db->exec('DELETE FROM colors');
        
        // Reset auto-increment counters
        $db->exec('DELETE FROM sqlite_sequence WHERE name IN (\'users\', \'colors\', \'admins\')');
    }
    
    public function testCreate()
    {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com'
        ];
        
        $userId = $this->userModel->create($data);
        
        $this->assertIsNumeric($userId);
        $this->assertGreaterThan(0, (int)$userId);
        
        $user = $this->userModel->find($userId);
        $this->assertEquals('Test User', $user['name']);
        $this->assertEquals('test@example.com', $user['email']);
    }
    
    public function testUpdate()
    {
        $userId = $this->userModel->create([
            'name' => 'Original Name',
            'email' => 'original@example.com'
        ]);
        
        $result = $this->userModel->update($userId, [
            'name' => 'Updated Name',
            'email' => 'updated@example.com'
        ]);
        
        $this->assertTrue($result);
        
        $user = $this->userModel->find($userId);
        $this->assertEquals('Updated Name', $user['name']);
        $this->assertEquals('updated@example.com', $user['email']);
    }
    
    public function testDelete()
    {
        $userId = $this->userModel->create([
            'name' => 'To Delete',
            'email' => 'delete@example.com'
        ]);
        
        $this->userModel->delete($userId);
        
        $user = $this->userModel->find($userId);
        $this->assertFalse($user);
    }
    
    public function testSyncColors()
    {
        $db = \src\Models\Database::getInstance();
        
        // Create user
        $userId = $this->userModel->create([
            'name' => 'Test User',
            'email' => 'test@example.com'
        ]);
        
        // Create colors
        $stmt = $db->prepare('INSERT INTO colors (name, hex_color) VALUES (?, ?)');
        $stmt->execute(['Red', '#ff0000']);
        $color1Id = (string)$db->lastInsertId();  // Convert to string for consistent comparison
        
        $stmt->execute(['Blue', '#0000ff']);
        $color2Id = (string)$db->lastInsertId();  // Convert to string for consistent comparison
        
        // Sync colors
        $this->userModel->syncColors($userId, [$color1Id, $color2Id]);
        
        $colorIds = $this->userModel->getColorIds($userId);
        $this->assertCount(2, $colorIds);
        $this->assertTrue(in_array($color1Id, $colorIds));
        $this->assertTrue(in_array($color2Id, $colorIds));
        
        // Update sync (remove one color)
        $this->userModel->syncColors($userId, [$color1Id]);
        
        $colorIds = $this->userModel->getColorIds($userId);
        $this->assertCount(1, $colorIds);
        $this->assertTrue(in_array($color1Id, $colorIds));
    }
    
    public function testGetColorIds()
    {
        $db = \src\Models\Database::getInstance();
        
        $userId = $this->userModel->create([
            'name' => 'Test User',
            'email' => 'test@example.com'
        ]);
        
        // Initially should be empty
        $colorIds = $this->userModel->getColorIds($userId);
        $this->assertEmpty($colorIds);
    }
    
    public function testCount()
    {
        $this->assertEquals(0, $this->userModel->count());
        
        $this->userModel->create(['name' => 'User 1', 'email' => 'user1@example.com']);
        $this->assertEquals(1, $this->userModel->count());
        
        $this->userModel->create(['name' => 'User 2', 'email' => 'user2@example.com']);
        $this->assertEquals(2, $this->userModel->count());
    }
    
    public function testPaginate()
    {
        // Create 15 users
        for ($i = 1; $i <= 15; $i++) {
            $this->userModel->create([
                'name' => "User $i",
                'email' => "user$i@example.com"
            ]);
        }
        
        // Test first page
        $page1 = $this->userModel->paginate(1, 10);
        $this->assertCount(10, $page1);
        
        // Test second page
        $page2 = $this->userModel->paginate(2, 10);
        $this->assertCount(5, $page2);
    }
    
    public function testGetColorsByPeriod()
    {
        $db = \src\Models\Database::getInstance();
        
        // Create user and color
        $userId = $this->userModel->create(['name' => 'Test User', 'email' => 'test@example.com']);
        $stmt = $db->prepare('INSERT INTO colors (name, hex_color) VALUES (?, ?)');
        $stmt->execute(['Red', '#ff0000']);
        $colorId = $db->lastInsertId();
        
        // Link color to user with specific date
        $db->exec("INSERT INTO user_colors (user_id, color_id, created_at) VALUES ($userId, $colorId, '2025-11-20 10:00:00')");
        
        // Test period search
        $results = $this->userModel->getColorsByPeriod('2025-11-20', '2025-11-21');
        $this->assertCount(1, $results);
        $this->assertEquals('Test User', $results[0]['user_name']);
        $this->assertEquals('Red', $results[0]['color_name']);
        
        // Test outside period
        $results = $this->userModel->getColorsByPeriod('2025-11-22', '2025-11-23');
        $this->assertEmpty($results);
    }
}
