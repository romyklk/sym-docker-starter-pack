<?php

/*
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
use Symfony\Contracts\Translation\TranslatorInterface;

 #[Route('/api/v1/users', name: 'api_users_')]
class UserApiController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MemberManager $memberManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

  #[Route('/toggle-status/{id}', name: 'toggle_status', methods: ['POST'])]
     #[IsGranted('ROLE_ADMIN')]
      public function toggleStatus(#[MapEntity] User $user): JsonResponse
      {
          $currentUser = $this->getUser();
          if (!$currentUser instanceof User) {
              throw new AccessDeniedException($this->translator->trans('app.user.api.error.not_authenticated'));
          }
            if (!$this->isGranted('ROLE_ADMIN')) {
              return new JsonResponse(['success' => false, 'message' => $this->translator->trans('app.user.api.error.access_denied')], Response::HTTP_FORBIDDEN);
          }

          if (!$this->memberManager->canViewMember($currentUser, $user)) {
              return new JsonResponse(['success' => false, 'message' => $this->translator->trans('app.user.api.error.no_member_access')], Response::HTTP_FORBIDDEN);
          }

          try {
              $user->setEnabled(!$user->isEnabled());
              $this->entityManager->flush();

              $messageKey = $user->isEnabled() ? 'app.user.api.success.status_updated.enabled' : 'app.user.api.success.status_updated.disabled';
              $message = $this->translator->trans($messageKey);
              $this->addFlash('success', $message);

              return new JsonResponse([
                  'success' => true,
                  'message' => $message,
              ]);
          } catch (\Exception $e) {
              $message = $this->translator->trans('app.user.api.error.status_update');
              $this->addFlash('error', $message);

              return new JsonResponse([
                  'success' => false,
                  'message' => $message,
              ], Response::HTTP_INTERNAL_SERVER_ERROR);
          }
      }
}
 */
