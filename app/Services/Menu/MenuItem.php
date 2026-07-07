<?php

namespace App\Core\Menu;

class MenuItem
{
    public function __construct(

        public string $title,

        public ?string $route = null,

        public ?string $icon = null,

        public ?string $permission = null,

        public array $children = []

    ) {
    }

    public function hasChildren(): bool
    {
        return count($this->children) > 0;
    }
}