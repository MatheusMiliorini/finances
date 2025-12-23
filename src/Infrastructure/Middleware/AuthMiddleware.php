<?php
namespace App\Infrastructure\Middleware;

use App\Domain\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware
{
    public function __invoke(Request $request, Handler $handler): Response
    {
        // Check if user_id exists in the session
        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            $response = new SlimResponse();
            // Redirect to login if not authenticated
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        // User is authenticated, proceed to the next handler
        return $handler->handle($request);
    }
}
