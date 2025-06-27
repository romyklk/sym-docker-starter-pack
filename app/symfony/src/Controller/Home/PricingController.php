<?php

namespace App\Controller\Home;

use App\Manager\PackagingManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PricingController extends AbstractController
{
    public function __construct(private readonly PackagingManager $packagingManager)
    {
    }

    #[Route('/pricing/{_locale}', name: 'app_pricing', requirements: ['_locale' => 'en|fr'], defaults: ['_locale' => 'fr'])]
    public function index(string $_locale = 'fr'): Response
    {
        return $this->render('pricing/pricing.html.twig', [
            'locale' => $_locale,
            'packagings' => $this->packagingManager->getAllPackagings(),
        ]);
    }
}
