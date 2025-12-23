<?php

namespace App\Domain;

class Category
{
    public int $id;
    public string $name;
    public ?string $icon = null;
    public ?int $parentId = null;
    public int $userId;

    /** @var Category[] */
    public array $children = [];
}
