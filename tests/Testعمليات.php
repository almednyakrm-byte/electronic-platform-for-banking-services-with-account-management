<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\عملياتController;
use App\Repository\عملياتRepository;
use App\Service\عملياتService;
use PDO;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class Testعمليات extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = Mockery::mock(PDO::class);
        $this->repository = Mockery::mock(عملياتRepository::class);
        $this->service = Mockery::mock(عملياتService::class);
        $this->controller = new عملياتController($this->service);
    }

    public function testGetAll()
    {
        $this->repository->shouldReceive('getAll')->andReturn([
            ['id' => 1, 'name' => 'Operation 1'],
            ['id' => 2, 'name' => 'Operation 2'],
        ]);

        $response = $this->controller->getAll();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Operation 1'],
            ['id' => 2, 'name' => 'Operation 2'],
        ], $response->getContent());
    }

    public function testGetById()
    {
        $this->repository->shouldReceive('getById')->with(1)->andReturn(['id' => 1, 'name' => 'Operation 1']);

        $response = $this->controller->getById(1);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Operation 1'], $response->getContent());
    }

    public function testCreate()
    {
        $this->service->shouldReceive('create')->with(['name' => 'Operation 1'])->andReturn(['id' => 1, 'name' => 'Operation 1']);

        $response = $this->controller->create(['name' => 'Operation 1']);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Operation 1'], $response->getContent());
    }

    public function testUpdate()
    {
        $this->service->shouldReceive('update')->with(1, ['name' => 'Operation 1'])->andReturn(['id' => 1, 'name' => 'Operation 1']);

        $response = $this->controller->update(1, ['name' => 'Operation 1']);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Operation 1'], $response->getContent());
    }

    public function testDelete()
    {
        $this->service->shouldReceive('delete')->with(1)->andReturn(true);

        $response = $this->controller->delete(1);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($response->getContent());
    }
}



// App\Controller\عملياتController.php

namespace App\Controller;

use App\Service\عملياتService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class عملياتController
{
    private $service;

    public function __construct(عملياتService $service)
    {
        $this->service = $service;
    }

    public function getAll()
    {
        $operations = $this->service->getAll();
        return new JsonResponse($operations, 200);
    }

    public function getById($id)
    {
        $operation = $this->service->getById($id);
        return new JsonResponse($operation, 200);
    }

    public function create(Request $request)
    {
        $operation = $this->service->create($request->request->all());
        return new JsonResponse($operation, 201);
    }

    public function update($id, Request $request)
    {
        $operation = $this->service->update($id, $request->request->all());
        return new JsonResponse($operation, 200);
    }

    public function delete($id)
    {
        $this->service->delete($id);
        return new JsonResponse(true, 200);
    }
}

// App\Service\عملياتService.php

namespace App\Service;

use App\Repository\عملياتRepository;

class عملياتService
{
    private $repository;

    public function __construct(عملياتRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getById($id)
    {
        return $this->repository->getById($id);
    }

    public function create($data)
    {
        return $this->repository->create($data);
    }

    public function update($id, $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}

// App\Repository\عملياتRepository.php

namespace App\Repository;

class عملياتRepository
{
    public function getAll()
    {
        // Implement database query to get all operations
    }

    public function getById($id)
    {
        // Implement database query to get operation by id
    }

    public function create($data)
    {
        // Implement database query to create a new operation
    }

    public function update($id, $data)
    {
        // Implement database query to update an operation
    }

    public function delete($id)
    {
        // Implement database query to delete an operation
    }
}