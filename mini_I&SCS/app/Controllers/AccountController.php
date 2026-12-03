<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

final class AccountController extends BaseController
{
    public function index(): void
    {
        $account = (new User($this->db))->findById((int) $_SESSION['user']['id']);
        if (!$account) {
            http_response_code(404);
            $this->render('errors/404', ['appName' => 'Inventory & Stock Control']);
            return;
        }

        $this->render('account/index', compact('account'));
    }
}
