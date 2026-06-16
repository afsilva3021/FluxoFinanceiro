<?php

namespace App\Controller;

use App\Core\Controller;

class LoginController extends Controller
{

    public function login(): void
    {
        $this->render('auth/login.twig', [
            'title' => 'Login',
        ]);
    }
    
}