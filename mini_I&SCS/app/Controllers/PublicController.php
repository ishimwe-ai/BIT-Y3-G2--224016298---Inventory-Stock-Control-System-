<?php

declare(strict_types=1);

namespace App\Controllers;

final class PublicController extends BaseController
{
    public function home(): void
    {
        $this->render('public/home', ['appName' => 'Inventory & Stock Control']);
    }

    public function about(): void
    {
        $this->render('public/about', ['appName' => 'Inventory & Stock Control']);
    }

    public function contact(): void
    {
        $this->render('public/contact', ['appName' => 'Inventory & Stock Control']);
    }
}
