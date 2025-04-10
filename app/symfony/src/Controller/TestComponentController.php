<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestComponentController extends AbstractController
{
    #[Route('/test/component', name: 'app_test_component')]
    public function index(): Response
    {
        return $this->render('test_component/index.html.twig', [
            'controller_name' => 'TestComponentController',
        ]);
    }
}
