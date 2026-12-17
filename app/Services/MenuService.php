<?php

namespace App\Services;

use App\Models\Menu;

class MenuService
{
    public function getHeaderMenu(): ?Menu
    {
        return Menu::with(['rootItems' => function ($q): void {
            $q->where('is_active', true)->with(['activeChildren']);
        }])
            ->where('location', 'header')
            ->where('is_active', true)
            ->first();
    }

    public function getFooterMenu(): ?Menu
    {
        return Menu::with(['rootItems' => function ($q): void {
            $q->where('is_active', true);
        }])
            ->where('location', 'footer')
            ->where('is_active', true)
            ->first();
    }
}
