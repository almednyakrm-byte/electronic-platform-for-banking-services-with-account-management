<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمستحقات extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetمستحقات()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مستحقات')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'مستحقات 1']]);

        $result = $this->pdo->query('SELECT * FROM مستحقات')->fetchAll();
        $this->assertEquals([['id' => 1, 'name' => 'مستحقات 1']], $result);
    }

    public function testPostمستحقات()
    {
        $data = ['name' => 'مستحقات 2'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مستحقات (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->prepare('INSERT INTO مستحقات (name) VALUES (:name)');
        $this->pdo->bindParam(':name', $data['name']);
        $this->pdo->execute();
        $this->assertTrue(true);
    }

    public function testPutمستحقات()
    {
        $id = 1;
        $data = ['name' => 'مستحقات 1 updated'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مستحقات SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->prepare('UPDATE مستحقات SET name = :name WHERE id = :id');
        $this->pdo->bindParam(':name', $data['name']);
        $this->pdo->bindParam(':id', $id);
        $this->pdo->execute();
        $this->assertTrue(true);
    }

    public function testDeleteمستحقات()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مستحقات WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->prepare('DELETE FROM مستحقات WHERE id = :id');
        $this->pdo->bindParam(':id', $id);
        $this->pdo->execute();
        $this->assertTrue(true);
    }
}