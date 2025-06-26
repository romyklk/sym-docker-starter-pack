<?php

declare(strict_types=1);

namespace App\Controller\Home;

use App\Entity\Waitlist;
use App\Form\WaitlistType;
use App\Manager\WaitlistManager;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

final class AppController extends AbstractController
{
    #[Route('/{_locale}', name: 'app_home', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function index(string $_locale = 'fr'): Response
    {
        $waitlist = new Waitlist();
        $waitlistForm = $this->createForm(WaitlistType::class, $waitlist, [
            'locale' => $_locale,
        ]);

        return $this->render('home/home.html.twig', [
            'locale' => $_locale,
            'waitlistForm' => $waitlistForm->createView(),
        ]);
    }

    #[Route('/waitlist', name: 'app_waitlist', methods: ['POST'])]
    public function waitlist(Request $request, WaitlistManager $waitlistManager, TranslatorInterface $translator): Response
    {
        $locale = $request->getLocale();
        $waitlist = new Waitlist();
        $form = $this->createForm(WaitlistType::class, $waitlist, [
            'locale' => $locale,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $waitlistManager->processWaitlistForm($waitlist);

            if ($result['success']) {
                return $this->render('home/_waitlist_success.html.twig');
            } else {
                // Gestion des différents types d'erreurs
                switch ($result['message']) {
                    case 'already_exists':
                        $this->addFlash('warning', $translator->trans('home.waitlist.flash.already_exists', [], 'home'));
                        break;
                    case 'registration_error':
                        $this->addFlash('error', $translator->trans('home.waitlist.flash.error', [], 'home'));
                        break;
                    default:
                        $this->addFlash('error', $translator->trans('home.waitlist.flash.error', [], 'home'));
                        break;
                }
            }
        }

        return $this->render('home/_waitlist_form.html.twig', [
            'waitlistForm' => $form->createView(),
        ]);
    }

    #[Route('/_sentry-test', name: 'sentry_test')]
    public function testLog(LoggerInterface $logger): void
    {
        $logger->error('My custom logged error. Date: '.date('Y-m-d H:i:s'));

        throw new \RuntimeException('Example exception.');
    }
}
