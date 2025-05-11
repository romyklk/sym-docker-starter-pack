<?php

namespace App\Controller\Middle;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PagesController extends AbstractController
{

    #[Route('/privacy', name: 'app_privacy')]
    public function privacy(): Response
    {
        $content = 'Contenu de la politique de confidentialité';

        return $this->render('pages/content.html.twig', [
            'page_title' => 'Politique de confidentialité',
            'heading_text' => 'Politique de confidentialité',
            'page_content' => $content,
        ]);
    }

    #[Route('/terms', name: 'app_terms')]
    public function terms(): Response
    {
        $content = 'Contenu des conditions d\'utilisation';

        return $this->render('pages/content.html.twig', [
            'page_title' => "Conditions d'utilisation",
            'heading_text' => "Conditions d'utilisation",
            'page_content' => $content,
        ]);
    }

    #[Route('/legal', name: 'app_legal')]
    public function legal(): Response
    {

        $content = 'Contenu des mentions légales';
        return $this->render('pages/content.html.twig', [
            'page_title' => 'Mentions légales',
            'heading_text' => 'Mentions légales',
            'page_content' => $content,
        ]);
    }
}
