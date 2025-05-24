<?php

namespace App\Controller\Middle;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class PagesController extends AbstractController
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    #[Route('/privacy', name: 'app_privacy')]
    public function privacy(): Response
    {
        return $this->render('pages/content.html.twig', [
            'page_title' => $this->translator->trans('app.privacy.title'),
            'heading_text' => $this->translator->trans('app.privacy.heading'),
            'page_content' => $this->translator->trans('app.privacy.content'),
        ]);
    }

    #[Route('/terms', name: 'app_terms')]
    public function terms(): Response
    {
        return $this->render('pages/content.html.twig', [
            'page_title' => $this->translator->trans('app.terms.title'),
            'heading_text' => $this->translator->trans('app.terms.heading'),
            'page_content' => $this->translator->trans('app.terms.content'),
        ]);
    }

    #[Route('/legal', name: 'app_legal')]
    public function legal(): Response
    {
        return $this->render('pages/content.html.twig', [
            'page_title' => $this->translator->trans('app.legal.title'),
            'heading_text' => $this->translator->trans('app.legal.heading'),
            'page_content' => $this->translator->trans('app.legal.content'),
        ]);
    }

    #[Route('/about', name: 'app_cookie')]
    public function about(): Response
    {
        return $this->render('about/about.html.twig', [
            'page_title' => $this->translator->trans('app.about.title'),
            'heading_text' => $this->translator->trans('app.about.heading'),
            'page_content' => $this->translator->trans('app.about.content'),
        ]);
    }
}
