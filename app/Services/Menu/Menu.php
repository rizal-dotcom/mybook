<?php

namespace App\Core\Menu;

class Menu
{
    protected array $items = [];

    public function add(MenuItem $item): static
    {
        $this->items[] = $item;

        return $this;
    }

    public function all(): array
    {
        return $this->items;
    }
}