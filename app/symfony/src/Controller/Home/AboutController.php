<?php

declare(strict_types=1);

namespace App\Controller\Home;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class AboutController extends AbstractController
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    #[Route('/about/{_locale}', name: 'app_about')]
    public function index(): Response
    {
        return $this->render('about/about.html.twig', [
            'page_title' => $this->translator->trans('about.page_title'),
            'debug_info' => [
                'values_title' => $this->translator->trans('about.values.title'),
                'story_title' => $this->translator->trans('about.story.title'),
                'mission_title' => $this->translator->trans('about.mission.title'),
            ],
        ]);
    }
}
