<?php

namespace App\AdminApp\AdminLogin\Http;

use Symfony\Bridge\Twig\Attribute\Template;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;


#[Route('/admin/login', name: 'admin_login')]
class AdminLoginController
{
    #[Template('@AdminLogin/admin_login.html.twig')]
    public function __invoke(AuthenticationUtils $authenticationUtils): array
    {
        return [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ];
    }
}
