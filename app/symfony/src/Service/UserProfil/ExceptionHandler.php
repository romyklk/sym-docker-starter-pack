<?php

namespace App\Service\UserProfil;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service centralisé pour la gestion des exceptions.
 */
class ExceptionHandler
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly RouterInterface $router,
        private readonly TranslatorInterface $translator,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    /**
     * Gère une exception avec message utilisateur et redirection.
     *
     * @param array<string, mixed> $routeParameters
     * @param array<string, mixed> $messageParameters
     */
    public function handleWithRedirect(
        \Exception $exception,
        string $userFriendlyMessageKey,
        string $redirectRoute = 'app_middle_user_profil_account',
        array $routeParameters = [],
        array $messageParameters = [],
    ): Response {
        $this->logException($exception);
        $this->addFlashMessage('error', $userFriendlyMessageKey, $messageParameters);

        $url = $this->router->generate($redirectRoute, $routeParameters);

        return new Response(
            '',
            Response::HTTP_FOUND,
            ['Location' => $url]
        );
    }

    /**
     * Gère une exception sans redirection (pour les cas internes).
     *
     * @param array<string, mixed> $messageParameters
     */
    public function handleWithoutRedirect(
        \Exception $exception,
        string $userFriendlyMessageKey,
        array $messageParameters = [],
        bool $includeExceptionMessage = true,
    ): void {
        $this->logException($exception);
        $this->addFlashMessage('error', $userFriendlyMessageKey, $messageParameters);
    }

    /**
     * Gère une exception et retourne un tableau pour les réponses JSON.
     *
     * @param array<string, mixed> $messageParameters
     *
     * @return array<string, mixed>
     */
    public function handleForJson(
        \Exception $exception,
        string $userFriendlyMessageKey,
        array $messageParameters = [],
        int $statusCode = 400,
    ): array {
        $this->logException($exception);

        $message = $this->translator->trans($userFriendlyMessageKey, $messageParameters);

        return [
            'success' => false,
            'error' => $message,
            'statusCode' => $statusCode,
        ];
    }

    /**
     * Log une exception si un logger est disponible.
     */
    private function logException(\Exception $exception): void
    {
        if ($this->logger) {
            $this->logger->error('Exception handled by ExceptionHandler: '.$exception->getMessage(), [
                'exception' => $exception,
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);
        }
    }

    /**
     * Ajoute un message flash traduit.
     *
     * @param array<string, mixed> $parameters
     */
    private function addFlashMessage(string $type, string $messageKey, array $parameters = []): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->hasSession()) {
            return;
        }

        $session = $request->getSession();
        $message = $this->translator->trans($messageKey, $parameters);

        if ($session->isStarted() && method_exists($session, 'getFlashBag')) {
            $session->getFlashBag()->add($type, $message);
        }
    }
}
