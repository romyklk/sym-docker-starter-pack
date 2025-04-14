<?php

declare(strict_types=1);

namespace App\Controller;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AppController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/home.html.twig');
    }

    #[Route('/_sentry-test', name: 'sentry_test')]
    public function testLog(LoggerInterface $logger): \RuntimeException
    {
        $logger->error('My custom logged error. Date: '.date('Y-m-d H:i:s'));

        return throw new \RuntimeException('Example exception.');
    }
}
