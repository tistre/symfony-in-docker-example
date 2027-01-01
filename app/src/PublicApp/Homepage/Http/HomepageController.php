<?php

namespace App\PublicApp\Homepage\Http;

use Symfony\Bridge\Twig\Attribute\Template;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/', name: 'homepage')]
class HomepageController
{
    #[Template('@Homepage/homepage.html.twig')]
    public function __invoke(): array
    {
        return [];
    }
}
