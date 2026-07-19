<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\حساباتController;
use App\Repository\حساباتRepository;
use App\Entity\حسابات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testحسابات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    public function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock('App\Repository\حساباتRepository');
        $this->controller = new حساباتController($this->repository);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new حسابات('1', 'name1', 'email1'),
                new حسابات('2', 'name2', 'email2'),
            ]);

        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetOne()
    {
        $id = '1';
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new حسابات($id, 'name1', 'email1'));

        $response = $this->controller->getOne($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPost()
    {
        $data = [
            'name' => 'name1',
            'email' => 'email1',
        ];
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new حسابات('1', $data['name'], $data['email']));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->post($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPut()
    {
        $id = '1';
        $data = [
            'name' => 'name1',
            'email' => 'email1',
        ];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new حسابات($id, $data['name'], $data['email']));
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new حسابات($id, $data['name'], $data['email']));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->put($id, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDelete()
    {
        $id = '1';
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new حسابات($id, 'name1', 'email1'));
        $this->repository->expects($this->once())
            ->method('remove')
            ->with(new حسابات($id, 'name1', 'email1'));

        $response = $this->controller->delete($id);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// App\Controller\حساباتController.php
namespace App\Controller;

use App\Repository\حساباتRepository;
use App\Entity\حسابات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class حساباتController
{
    private $repository;

    public function __construct(حساباتRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        $accounts = $this->repository->findAll();
        return new Response(json_encode($accounts), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function getOne($id)
    {
        $account = $this->repository->find($id);
        return new Response(json_encode($account), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function post(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $account = new حسابات('1', $data['name'], $data['email']);
        $this->repository->save($account);
        return new Response('', Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
    }

    public function put($id, Request $request)
    {
        $account = $this->repository->find($id);
        $data = json_decode($request->getContent(), true);
        $account->setName($data['name']);
        $account->setEmail($data['email']);
        $this->repository->save($account);
        return new Response('', Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function delete($id)
    {
        $account = $this->repository->find($id);
        $this->repository->remove($account);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}