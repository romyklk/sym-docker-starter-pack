<?php

namespace App\Service\UserProfil;

use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service centralisé pour la gestion des erreurs de formulaires.
 */
class FormErrorHandler
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Traite toutes les erreurs d'un formulaire et les ajoute aux messages flash.
     */
    public function handleErrors(FormInterface $form): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->hasSession()) {
            return;
        }

        $session = $request->getSession();

        if (!$session->isStarted()) {
            return;
        }

        foreach ($form->getErrors(true) as $error) {
            if (method_exists($session, 'getFlashBag')) {
                $session->getFlashBag()->add('error', (string) $error);
            }
        }
    }

    /**
     * Traite les erreurs d'un formulaire et retourne un tableau des messages d'erreur.
     *
     * @return array<string>
     */
    public function getErrorMessages(FormInterface $form): array
    {
        $errors = [];

        foreach ($form->getErrors(true) as $error) {
            $errors[] = (string) $error;
        }

        return $errors;
    }

    /**
     * Vérifie si un formulaire a des erreurs.
     */
    public function hasErrors(FormInterface $form): bool
    {
        return count($form->getErrors(true)) > 0;
    }

    /**
     * Ajoute un message d'erreur personnalisé.
     *
     * @param array<string, mixed> $parameters
     */
    public function addError(string $messageKey, array $parameters = []): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->hasSession()) {
            return;
        }

        $session = $request->getSession();
        $message = $this->translator->trans($messageKey, $parameters);
        if ($session->isStarted() && method_exists($session, 'getFlashBag')) {
            $session->getFlashBag()->add('error', $message);
        }
    }

    /**
     * Ajoute un message de succès.
     *
     * @param array<string, mixed> $parameters
     */
    public function addSuccess(string $messageKey, array $parameters = []): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request || !$request->hasSession()) {
            return;
        }

        $session = $request->getSession();
        $message = $this->translator->trans($messageKey, $parameters);
        if ($session->isStarted() && method_exists($session, 'getFlashBag')) {
            $session->getFlashBag()->add('success', $message);
        }
    }
}
