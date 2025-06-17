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
    ) {}

    /**
     * Ajoute les messages flash appropriés selon le résultat de duplication.
     */
    public function addFlashMessagesFromResult(DuplicationResult $result): void
    {
        $session = $this->requestStack->getSession();

        if (!$session) {
            return;
        }

        // Messages de succès
        if ($result->getSuccessCount() > 0) {
            $message = $this->translator->trans(
                'availability.messages.success.duplicated',
                ['%count%' => $result->getSuccessCount()],
                'availability'
            );
            $session->getFlashBag()->add('success', $message);
        }

        // Messages d'erreur/avertissement
        foreach ($result->getErrors() as $error) {
            $type = $result->hasValidationErrors() ? 'error' : 'warning';
            $session->getFlashBag()->add($type, $error);
        }
    }
}
