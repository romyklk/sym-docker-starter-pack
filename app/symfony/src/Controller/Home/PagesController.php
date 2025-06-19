<?php

namespace App\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class PagesController extends AbstractController
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    #[Route('/privacy/{_locale}', name: 'app_privacy')]
    public function privacy(): Response
    {
        return $this->render('pages/content.html.twig', [
            'page_title' => $this->translator->trans('app.privacy.title'),
            'heading_text' => $this->translator->trans('app.privacy.heading'),
            'page_content' => $this->translator->trans('app.privacy.content'),
        ]);
    }

    #[Route('/terms/{_locale}', name: 'app_terms')]
    public function terms(): Response
    {
        return $this->render('pages/terms.html.twig', [
            'page_title' => $this->translator->trans('app.terms.title'),
            'heading_text' => $this->translator->trans('app.terms.heading'),
            'page_content' => $this->translator->trans('app.terms.content'),
        ]);
    }

    #[Route('/legal/{_locale}', name: 'app_legal')]
    public function legal(): Response
    {
        return $this->render('pages/legal_notice.html.twig', [
            'page_title' => $this->translator->trans('app.legal.title'),
            'heading_text' => $this->translator->trans('app.legal.heading'),
            'page_content' => $this->translator->trans('app.legal.content'),
        ]);
    }

    #[Route('/about/{_locale}', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('about/about.html.twig');
    }
}
