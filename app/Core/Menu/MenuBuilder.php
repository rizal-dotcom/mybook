<?php

namespace App\Core\Menu;

class MenuBuilder
{
    public function build(): Menu
    {
        $menu = new Menu();

        foreach (config('menu', []) as $item) {

            $menu->add(
                new MenuItem(
                    title: $item['title'],
                    route: $item['route'] ?? null,
                    icon: $item['icon'] ?? null,
                    children: $item['children'] ?? [],
                )
            );

        }

        return $menu;
    }
}