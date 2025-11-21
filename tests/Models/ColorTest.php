<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025
*/

namespace Tests\Models;

use PHPUnit\Framework\TestCase;
use src\Models\Color;

class ColorTest extends TestCase
{
    private $colorModel;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->colorModel = new Color();
        
        // Clean up tables
        $db = \src\Models\Database::getInstance();
        $db->exec('DELETE FROM user_colors');
        $db->exec('DELETE FROM colors');
        $db->exec('DELETE FROM users');
        
        // Reset auto-increment counters
        $db->exec('DELETE FROM sqlite_sequence WHERE name IN (\'users\', \'colors\', \'admins\')');
    }
    
    public function testCreate()
    {
        $colorId = $this->colorModel->create('Red', '#ff0000');
        
        $this->assertIsNumeric($colorId);
        $this->assertGreaterThan(0, (int)$colorId);
        
        $color = $this->colorModel->find($colorId);
        $this->assertEquals('Red', $color['name']);
        $this->assertEquals('#ff0000', $color['hex_color']);
    }
    
    public function testCreateWithDefaultColor()
    {
        $colorId = $this->colorModel->create('Default Color');
        
        $color = $this->colorModel->find($colorId);
        $this->assertEquals('#4f46e5', $color['hex_color']);
    }
    
    public function testUpdate()
    {
        $colorId = $this->colorModel->create('Original', '#000000');
        
        $result = $this->colorModel->update($colorId, 'Updated', '#ffffff');
        
        $this->assertTrue($result);
        
        $color = $this->colorModel->find($colorId);
        $this->assertEquals('Updated', $color['name']);
        $this->assertEquals('#ffffff', $color['hex_color']);
    }
    
    public function testDeleteWithoutAssociations()
    {
        $colorId = $this->colorModel->create('To Delete', '#ff0000');
        
        $result = $this->colorModel->delete($colorId);
        
        $this->assertTrue($result);
        
        $color = $this->colorModel->find($colorId);
        $this->assertFalse($color);
    }
    
    public function testDeleteWithAssociations()
    {
        $db = \src\Models\Database::getInstance();
        
        // Create color
        $colorId = $this->colorModel->create('Associated Color', '#ff0000');
        
        // Create user
        $stmt = $db->prepare('INSERT INTO users (name, email) VALUES (?, ?)');
        $stmt->execute(['Test User', 'test@example.com']);
        $userId = $db->lastInsertId();
        
        // Associate color with user
        $stmt = $db->prepare('INSERT INTO user_colors (user_id, color_id) VALUES (?, ?)');
        $stmt->execute([$userId, $colorId]);
        
        // Try to delete - should fail
        $result = $this->colorModel->delete($colorId);
        
        $this->assertFalse($result);
        
        // Color should still exist
        $color = $this->colorModel->find($colorId);
        $this->assertNotFalse($color);
        $this->assertEquals('Associated Color', $color['name']);
    }
    
    public function testCount()
    {
        $this->assertEquals(0, $this->colorModel->count());
        
        $this->colorModel->create('Color 1', '#ff0000');
        $this->assertEquals(1, $this->colorModel->count());
        
        $this->colorModel->create('Color 2', '#00ff00');
        $this->assertEquals(2, $this->colorModel->count());
    }
    
    public function testPaginate()
    {
        // Create 15 colors
        for ($i = 1; $i <= 15; $i++) {
            $this->colorModel->create("Color $i", sprintf('#%06X', mt_rand(0, 0xFFFFFF)));
        }
        
        // Test first page
        $page1 = $this->colorModel->paginate(1, 10);
        $this->assertCount(10, $page1);
        
        // Test second page
        $page2 = $this->colorModel->paginate(2, 10);
        $this->assertCount(5, $page2);
    }
    
    public function testAll()
    {
        $this->colorModel->create('Red', '#ff0000');
        $this->colorModel->create('Green', '#00ff00');
        $this->colorModel->create('Blue', '#0000ff');
        
        $colors = $this->colorModel->all();
        
        $this->assertCount(3, $colors);
        $this->assertArrayHasKey('user_count', $colors[0]);
    }
}
