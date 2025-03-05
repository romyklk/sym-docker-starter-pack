<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Manager\MemberManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/users', name: 'api_users_')]
class UserApiController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MemberManager $memberManager,
    ) {
    }

    #[Route('/toggle-status/{id}', name: 'toggle_status', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function toggleStatus(#[MapEntity] User $user): JsonResponse
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }
        if (!$this->isGranted('ROLE_ADMIN')) {
            return new JsonResponse(['success' => false, 'message' => 'Accès refusé'], Response::HTTP_FORBIDDEN);
        }

        if (!$this->memberManager->canViewMember($currentUser, $user)) {
            return new JsonResponse(['success' => false, 'message' => 'Vous n\'avez pas accès à ce membre'], Response::HTTP_FORBIDDEN);
        }

        try {
            $user->setEnabled(!$user->isEnabled());
            $this->entityManager->flush();

            $status = $user->isEnabled() ? 'activé' : 'désactivé';
            $this->addFlash('success', "L'utilisateur a été $status avec succès");

            return new JsonResponse([
                'success' => true,
                'message' => "L'utilisateur a été $status avec succès",
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du statut');

            return new JsonResponse([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour du statut',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
