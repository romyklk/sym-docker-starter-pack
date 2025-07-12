<?php

namespace App\Controller\Home;

use App\Service\PackagingCacheService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PricingController extends AbstractController
{
    public function __construct(
        private readonly PackagingCacheService $packagingCacheService,
    ) {
    }

    #[Route('/pricing/{_locale}', name: 'app_pricing', requirements: ['_locale' => 'en|fr'], defaults: ['_locale' => 'fr'])]
    public function index(string $_locale = 'fr'): Response
    {
        return $this->render('pricing/pricing.html.twig', [
            'locale' => $_locale,
            'packagings' => $this->packagingCacheService->getMonthlyPackagings(), // Par défaut mensuel
        ]);
    }

    /**
     * AJAX endpoint for Turbo Frame to switch between monthly/yearly plans.
     */
    #[Route('/pricing/plans/{billingType}', name: 'app_pricing_plans', requirements: ['billingType' => 'monthly|yearly'], methods: ['GET'])]
    public function getPlans(string $billingType): Response
    {
        $packagings = $this->packagingCacheService->getPackagingsByBillingType($billingType);

        return $this->render('pricing/_plans_grid.html.twig', [
            'packagings' => $packagings,
            'billingType' => $billingType,
        ]);
    }
}
