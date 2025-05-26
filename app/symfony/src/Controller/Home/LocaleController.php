<?php

namespace App\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LocaleController extends AbstractController
{
    #[Route('/change-locale/{locale}', name: 'app_change_locale')]
    public function changeLocale(Request $request, string $locale): Response
    {
        $request->getSession()->set('_locale', $locale);
        $referer = $request->headers->get('referer');
        if (null === $referer) {
            return $this->redirectToRoute('app_home');
        }

        return $this->redirect($referer);
    }
}
