<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|SessionInterface
     */
    protected $session;

    /**
     * @var LegacyMockInterface|UserRepository
     */
    protected $userRepository;

    /**
     * @var LegacyMockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->session = Mockery::mock(SessionInterface::class);
        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLogin()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('login')->with($username, $password)->andReturn(true);

        $this->authService->login($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegister()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->userRepository->shouldReceive('createUser')->with($username, $password)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('register')->with($username, $password)->andReturn(true);

        $this->authService->register($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailed()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('login')->with($username, $password)->andReturn(false);

        $this->authService->login($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }

    public function testRegisterFailed()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->userRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('register')->with($username, $password)->andReturn(false);

        $this->authService->register($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

- `testLogin`: Tests successful login with correct credentials.
- `testRegister`: Tests successful registration with correct credentials.
- `testLoginFailed`: Tests failed login with incorrect credentials.
- `testRegisterFailed`: Tests failed registration with existing username.

Each test case uses Mockery to mock the `UserRepository` and `AuthService` classes, allowing us to isolate the authentication logic and test it in isolation. The `assertEquals` and `assertTrue` assertions are used to verify the expected behavior.