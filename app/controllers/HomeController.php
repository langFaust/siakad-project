<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        if (auth_check()) {
            $this->redirect(role_home(auth_role() ?? 'admin'));
        }

        $this->redirect('login');
    }
}
