<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Supplier;

final class SupplierController extends BaseController
{
    public function index(): void
    {
        $this->render('suppliers/index', ['suppliers' => (new Supplier($this->db))->all()]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $_SESSION['flash_error'] = 'Invalid or missing security token.';
            $this->redirect('suppliers');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $contact = trim((string) ($_POST['contact_person'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if ($name === '' || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $_SESSION['flash_error'] = 'Supplier name is required and email must be valid.';
            $this->redirect('suppliers');
        }

        (new Supplier($this->db))->create([
            'name' => $name,
            'contact_person' => $contact ?: null,
            'phone' => $phone ?: null,
            'email' => $email ?: null,
        ]);
        $_SESSION['flash_success'] = 'Supplier added successfully.';
        $this->redirect('suppliers');
    }
}
