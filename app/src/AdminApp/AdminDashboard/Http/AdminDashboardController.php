<?php

namespace App\AdminApp\AdminDashboard\Http;

use Symfony\Bridge\Twig\Attribute\Template;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/admin', name: 'admin_dashboard')]
class AdminDashboardController
{
    #[Template('@AdminDashboard/admin_dashboard.html.twig')]
    public function __invoke(): array
    {
        return [];
    }
}
