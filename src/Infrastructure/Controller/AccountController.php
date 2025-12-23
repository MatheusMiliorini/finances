<?php
namespace App\Infrastructure\Controller;

use App\Infrastructure\Repository\AccountRepository;
use App\Infrastructure\Repository\CategoryRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class AccountController
{
    public function __construct(
        private AccountRepository $repository,
        private Twig $twig
    ) {
    }

    public function list(Request $request, Response $response): Response
    {
        $userId = 1; // Simulation
        $accounts = $this->repository->getByUserId($userId);

        return $this->twig->render($response, 'accounts.twig', [
            'accounts' => $accounts
        ]);
    }

    // public function showCreateForm(Request $request, Response $response): Response
    // {
    //     $userId = 1;

    //     $availableIcons = [
    //         'home',
    //         'shopping-cart',
    //         'utensils',
    //         'car',
    //         'bus',
    //         'tv',
    //         'ticket',
    //         'heart-pulse',
    //         'banknote',
    //         'trending-up',
    //         'piggy-bank',
    //         'pie-chart',
    //         'settings',
    //         'user',
    //         'bell',
    //         'help-circle',
    //         'briefcase',
    //         'coffee'
    //     ];

    //     return $this->twig->render($response, 'category-form.twig', [
    //         'allCategories' => $this->repository->getByUserId($userId),
    //         'availableIcons' => $availableIcons
    //     ]);
    // }

    // public function showEditForm(Request $request, Response $response, array $args): Response
    // {
    //     $userId = 1;
    //     $category = $this->repository->getById((int) $args['id']);

    //     if (!$category) {
    //         return $response->withStatus(404);
    //     }

    //     return $this->twig->render($response, 'category-form.twig', [
    //         'category' => $category,
    //         'allCategories' => $this->repository->getByUserId($userId)
    //     ]);
    // }

    // public function create(Request $request, Response $response): Response
    // {
    //     $data = $request->getParsedBody();
    //     $data['userId'] = 1;
    //     $data['parentId'] = !empty($data['parentId']) ? $data['parentId'] : null;

    //     $this->repository->create($data);

    //     // Redirect back to the main list
    //     return $response
    //         ->withHeader('Location', '/categories')
    //         ->withStatus(302);
    // }

    // public function update(Request $request, Response $response, array $args): Response
    // {
    //     $id = (int) $args['id'];

    //     $data = $request->getParsedBody();
    //     $data['parentId'] = !empty($data['parentId']) ? $data['parentId'] : null;

    //     $this->repository->update($id, $data);

    //     return $response
    //         ->withHeader('Location', '/categories')
    //         ->withStatus(302);
    // }

    // public function delete(Request $request, Response $response, array $args): Response
    // {
    //     $id = (int) $args['id'];
    //     $this->repository->delete($id);

    //     // 2. Redirect back to the list
    //     return $response
    //         ->withHeader('Location', '/categories')
    //         ->withStatus(302);
    // }
}
