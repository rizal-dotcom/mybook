<?php

namespace App\Core\Menu;

class MenuItem
{
    public function __construct(
        public string $title,
        public ?string $route = null,
        public ?string $icon = null,
        public array $children = [],
    ) {}
}