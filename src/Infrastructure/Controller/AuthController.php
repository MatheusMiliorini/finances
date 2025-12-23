<?php
namespace App\Infrastructure\Controller;

use App\Infrastructure\Repository\UserRepository;
use Slim\Views\Twig;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController
{
    public function __construct(
        private Twig $twig,
        private UserRepository $userRepository
    ) {
    }

    public function showLoginForm(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'login.twig', [
            'request' => $request
        ]);
    }

    public function showRegisterForm(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'register.twig', [
            'request' => $request
        ]);
    }

    public function register(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        // 1. Check if user already exists
        if ($this->userRepository->findByEmail($data['email'])) {
            // In a real app, you'd send an error message back to the template
            return $response->withHeader('Location', '/register?error=email_taken')->withStatus(302);
        }

        // 2. Create the user
        $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password']
        ]);

        // 3. Redirect to login
        return $response->withHeader('Location', '/login?success=account_created')->withStatus(302);
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // 1. Find user by email
        $user = $this->userRepository->findByEmail($email);

        // 2. Verify user exists and password is correct
        if ($user && password_verify($password, $user->password)) {

            // 3. Regenerate session ID for security (prevents session fixation)
            session_regenerate_id(true);

            // 4. Store user data in Session
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->name;

            // 5. Redirect to dashboard (categories)
            return $response
                ->withHeader('Location', '/categories')
                ->withStatus(302);
        }

        // 6. If it fails, redirect back to login with error
        return $response
            ->withHeader('Location', '/login?error=invalid_credentials')
            ->withStatus(302);
    }

    public function logout(Request $request, Response $response): Response
    {
        session_destroy();
        return $response->withHeader('Location', '/login')->withStatus(302);
    }
}
