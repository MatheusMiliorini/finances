<?php
namespace App\Domain;

class Account
{
    public int $id;
    public int $userId;
    public string $name;
    public float $initial_balance;
    public int $active;
    public string $created_at;

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->userId = (int) ($data['userId'] ?? 0);
        $this->name = $data['name'] ?? '';
        $this->initial_balance = (float) ($data['initial_balance'] ?? 0.0);
        $this->active = (int) ($data['active'] ?? 1);
        $this->created_at = $data['created_at'] ?? '';
    }
}
