<?php

namespace App\Core\Menu;

class MenuBuilder
{
    public function build(): Menu
    {
        $menu = new Menu();

        foreach (config('menu') as $item) {

            $menu->add(

                new MenuItem(

                    title: $item['title'],

                    route: $item['route'],

                    icon: $item['icon'],

                    permission: $item['permission'],

                    children: $item['children']

                )

            );

        }

        return $menu;
    }
}