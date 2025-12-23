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
        $userId = $_SESSION['user_id'];
        $accounts = $this->repository->getByUserId($userId);

        return $this->twig->render($response, 'accounts.twig', [
            'accounts' => $accounts
        ]);
    }

    public function showCreateForm(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'account-form.twig');
    }

    public function showEditForm(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $account = $this->repository->getById($id); // Ensure this method exists in your Repo

        if (!$account) {
            return $response->withStatus(404);
        }

        return $this->twig->render($response, 'account-form.twig', [
            'account' => $account
        ]);
    }

    public function create(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        // 1. Prepare and Sanitize Data
        $accountData = [
            'userId' => 1, // Simulated current user
            'name' => trim($data['name'] ?? ''),
            'initial_balance' => (float) ($data['initial_balance'] ?? 0.0),
            'active' => (int) ($data['active'] ?? 1)
        ];

        // 2. Simple Validation (Optional but recommended)
        if (empty($accountData['name'])) {
            // You could return to the form with an error here
            return $response->withStatus(400);
        }

        // 3. Save to Repository
        $this->repository->create($accountData);

        // 4. Redirect to the listing page (PRG Pattern)
        return $response
            ->withHeader('Location', '/accounts')
            ->withStatus(302);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $data = $request->getParsedBody();

        $accountData = [
            'name' => trim($data['name'] ?? ''),
            'initial_balance' => (float) ($data['initial_balance'] ?? 0.0),
            'active' => (int) ($data['active'] ?? 1)
        ];

        $this->repository->update($id, $accountData);

        return $response
            ->withHeader('Location', '/accounts')
            ->withStatus(302);
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        $this->repository->delete($id);

        return $response
            ->withHeader('Location', '/accounts')
            ->withStatus(302);
    }
}
