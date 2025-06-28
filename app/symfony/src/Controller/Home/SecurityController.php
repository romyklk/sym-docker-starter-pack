<?php

namespace App\Controller\Home;

use App\Form\LoginFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(
        path: '/login/{_locale}',
        name: 'app_login',
        requirements: ['_locale' => 'fr|en'],
        defaults: ['_locale' => 'fr'],
        methods: ['GET', 'POST']
    )]
    public function login(AuthenticationUtils $authenticationUtils, RateLimiterFactory $loginLimiter, Request $request): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_middle_user_profil_account');
        }

        $limiter = $loginLimiter->create($request->getClientIp() ?? 'global');
        if (false === $limiter->consume(1)->isAccepted()) {
            $this->addFlash('error', 'Trop de tentatives, veuillez patienter.');

            return $this->redirectToRoute('app_home', ['_locale' => $request->getLocale()]);
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        $form = $this->createForm(LoginFormType::class, [
            '_username' => $lastUsername,
        ]);

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'form' => $form->createView(),
            'error' => $error,
        ]);
    }

    #[Route(
        path: '/admin_ze34xev/login/{_locale}',
        name: 'admin_login',
        requirements: ['_locale' => 'fr|en'],
        defaults: ['_locale' => 'fr']
    )]
    public function admin(AuthenticationUtils $authenticationUtils, RateLimiterFactory $adminLoginLimiter, Request $request): Response
    {
        $limiter = $adminLoginLimiter->create($request->getClientIp() ?? 'global');
        if (false === $limiter->consume(1)->isAccepted()) {
            $this->addFlash('error', 'Trop de tentatives, veuillez patienter.');

            return $this->redirectToRoute('admin_login', ['_locale' => $request->getLocale()]);
        }

        $lastUsername = $authenticationUtils->getLastUsername();

        $form = $this->createForm(LoginFormType::class, [
            '_username' => $lastUsername,
        ]);

        return $this->render('security/login.html.twig', [
            'error' => $authenticationUtils->getLastAuthenticationError(),
            'admin' => 'Admin',
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        path: '/logout/{_locale}',
        name: 'app_logout',
        requirements: ['_locale' => 'fr|en'],
        defaults: ['_locale' => 'fr']
    )]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route(
        path: '/admin_ze34xev/logout/{_locale}',
        name: 'admin_logout',
        requirements: ['_locale' => 'fr|en'],
        defaults: ['_locale' => 'fr']
    )]
    public function logout_admin(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
