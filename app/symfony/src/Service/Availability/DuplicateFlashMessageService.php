<?php

namespace App\Service\Availability;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service pour gérer les messages flash de duplication.
 *
 * Principe SRP : Responsable uniquement de la gestion des messages utilisateur.
 */
class DuplicateFlashMessageService
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Ajoute les messages flash appropriés selon le résultat de duplication.
     */
    public function addFlashMessagesFromResult(DuplicationResult $result): void
    {
        $session = $this->requestStack->getSession();

        // Messages de succès
        if ($result->getSuccessCount() > 0) {
            $message = $this->translator->trans(
                'availability.messages.success.duplicated',
                ['%count%' => $result->getSuccessCount()],
                'availability'
            );
            // Utiliser la méthode moderne pour les flash messages
            $session->set('_flash/success', [$message]);
        }

        // Messages d'erreur/avertissement
        $errorMessages = [];
        $warningMessages = [];

        foreach ($result->getErrors() as $error) {
            if ($result->hasValidationErrors()) {
                $errorMessages[] = $error;
            } else {
                $warningMessages[] = $error;
            }
        }

        if (!empty($errorMessages)) {
            $session->set('_flash/error', $errorMessages);
        }

        if (!empty($warningMessages)) {
            $session->set('_flash/warning', $warningMessages);
        }
    }
}
