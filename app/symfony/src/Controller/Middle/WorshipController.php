<?php

namespace App\Controller\Middle;

use App\Entity\Invite;
use App\Entity\User;
use App\Entity\Worship;
use App\Form\InviteType;
use App\Form\WorshipType;
use App\Form\DuplicateWorshipType;
use App\Manager\InviteManager;
use App\Manager\WorshipManager;
use App\Security\Voter\AccessVoter;
use App\Service\Worship\DuplicateOrchestratorInterface;
use App\Service\Worship\QuotaManagerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('middle/worship', name: 'app_middle_worship_')]
#[IsGranted('VIEW_ENTITE')]
final class WorshipController extends AbstractController
{
    public function __construct(
        private readonly WorshipManager $worshipManager,
        private readonly InviteManager $inviteManager,
        private readonly DuplicateOrchestratorInterface $duplicateOrchestrator,
        private readonly QuotaManagerService $quotaManager,
        private readonly TranslatorInterface $translator,
    ) {}

    #[Route(name: 'index', methods: ['GET'])]
    public function index(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $result = $this->worshipManager->getFilteredAndPaginatedWorships($request);

        return $this->render('middle/worship/index.html.twig', $result);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $worship = new Worship();
        $worship->setEstimatedMembers(0);

        $form = $this->createForm(WorshipType::class, $worship, [
            'creation_mode' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'worship_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->worshipManager->create($worship);

            return $this->redirectToRoute('app_middle_worship_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/worship/new.html.twig', [
            'worship' => $worship,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Worship $worship, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $form = $this->createForm(WorshipType::class, $worship, [
            'creation_mode' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'worship_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->worshipManager->update($worship);

            return $this->redirectToRoute('app_middle_worship_index', [], Response::HTTP_SEE_OTHER);
        }

        $invite = new Invite();
        $invite->setWorship($worship);
        $invite->setCreatedBy($currentUser);
        $formInvite = $this->createForm(InviteType::class, $invite);
        $formInvite->handleRequest($request);

        if ($formInvite->isSubmitted() && $formInvite->isValid()) {
            $this->inviteManager->create($invite);

            return $this->redirectToRoute('app_middle_worship_edit', ['id' => $invite->getWorship()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/worship/edit.html.twig', [
            'worship' => $worship,
            'form' => $form,
            'formInvite' => $formInvite,
        ]);
    }

    #[Route('/{id}/invite', name: 'invite_delete', methods: ['GET', 'POST'])]
    public function invite_delete(Request $request, Invite $invite, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $this->inviteManager->delete($invite);

        return $this->redirectToRoute(
            'app_middle_worship_edit',
            [
                'id' => $invite->getWorship()->getId(),
            ],
            Response::HTTP_SEE_OTHER
        );
    }

    #[Route('/{id}/update-participants', name: 'update_participants', methods: ['POST'])]
    public function updateParticipants(Request $request, Worship $worship, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $data = json_decode($request->getContent(), true);
        $participants = isset($data['participants']) ? (int) $data['participants'] : null;

        $success = $this->worshipManager->updateParticipants($worship, $participants, $currentUser);

        return $this->json([
            'success' => $success,
            'redirect' => $this->generateUrl('app_middle_worship_index'),
        ]);
    }

    #[Route('/{id}/duplicate', name: 'duplicate', methods: ['GET', 'POST'])]
    public function duplicate(Request $request, Worship $worship, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User || $worship->getEntity() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        $entite = $worship->getEntity();

        // Récupérer les informations de quota
        $quotaInfo = $this->quotaManager->getQuotaInfo($entite);

        $form = $this->createForm(DuplicateWorshipType::class, null, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'duplicate_worship_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $formData = $form->getData();

            // Debug temporaire
            $this->addFlash('info', 'DEBUG: duplicatePhotos = ' . ($formData['duplicatePhotos'] ? 'true' : 'false'));
            $this->addFlash('info', 'DEBUG: duplicateInvites = ' . ($formData['duplicateInvites'] ? 'true' : 'false'));

            // Validation personnalisée des champs de récurrence
            $this->validateRecurrenceFields($form, $formData);

            // Si le formulaire est valide après nos validations personnalisées
            if ($form->isValid()) {
                // Calculer le nombre estimé de duplications
                $estimatedDuplications = $this->duplicateOrchestrator->estimateDuplicationCount($worship, $formData);

                // Vérifier le quota avant duplication
                if (!$this->quotaManager->canDuplicate($entite, $estimatedDuplications)) {
                    $maxDuplicatable = $this->quotaManager->getMaxDuplicatable($entite, $estimatedDuplications);

                    if (0 === $maxDuplicatable) {
                        $this->addFlash('error', $this->translator->trans(
                            'availability.quota.exhausted',
                            ['%max%' => $quotaInfo['max']],
                            'availability'
                        ));

                        return $this->render('middle/worship/duplicate.html.twig', [
                            'worship' => $worship,
                            'form' => $form,
                            'quotaInfo' => $quotaInfo,
                            'canDuplicate' => false,
                        ]);
                    } else {
                        $this->addFlash('error', $this->translator->trans(
                            'availability.quota.limited',
                            ['%requested%' => $estimatedDuplications, '%allowed%' => $maxDuplicatable],
                            'availability'
                        ));

                        return $this->render('middle/worship/duplicate.html.twig', [
                            'worship' => $worship,
                            'form' => $form,
                            'quotaInfo' => $quotaInfo,
                            'canDuplicate' => false,
                        ]);
                    }
                }

                $this->addFlash('info', 'DEBUG: Démarrage de la duplication');
                $result = $this->duplicateOrchestrator->processDuplication($worship, $formData);
                $this->addFlash('info', 'DEBUG: Duplication terminée, résultat: ' . ($result->isSuccessful() ? 'succès' : 'échec'));

                // Si duplication réussie, consommer le quota
                if ($result->isSuccessful()) {
                    $actualDuplications = $result->getSuccessCount();
                    $this->quotaManager->consumeQuota($entite, $actualDuplications);
                }

                $response = $this->handleDuplicationResult($result, $worship, $form);
                if (null !== $response) {
                    return $response;
                }
            }
        }

        return $this->render('middle/worship/duplicate.html.twig', [
            'worship' => $worship,
            'form' => $form,
            'quotaInfo' => $quotaInfo,
            'canDuplicate' => $quotaInfo['remaining'] > 0,
        ]);
    }

    /**
     * Valide les champs de récurrence selon le mode sélectionné.
     */
    private function validateRecurrenceFields($form, array $formData): void
    {
        $selectionMode = $formData['selectionMode'] ?? 'manual';

        if ('recurrence' === $selectionMode) {
            // Validation spécifique à la récurrence
            if (empty($formData['recurrenceType'])) {
                $form->get('recurrenceType')->addError(new FormError(
                    $this->translator->trans('worship.validation.recurrence_type_required', [], 'worship')
                ));
            }

            if (null === $formData['recurrenceDay']) {
                $form->get('recurrenceDay')->addError(new FormError(
                    $this->translator->trans('worship.validation.recurrence_day_required', [], 'worship')
                ));
            }

            if (!$formData['recurrenceStartDate']) {
                $form->get('recurrenceStartDate')->addError(new FormError(
                    $this->translator->trans('worship.validation.recurrence_start_date_required', [], 'worship')
                ));
            }

            if (!$formData['recurrenceEndDate']) {
                $form->get('recurrenceEndDate')->addError(new FormError(
                    $this->translator->trans('worship.validation.recurrence_end_date_required', [], 'worship')
                ));
            }
        } elseif ('manual' === $selectionMode) {
            // Validation spécifique à la sélection manuelle
            if (empty($formData['selectedDates'])) {
                $form->get('selectedDates')->addError(new FormError(
                    $this->translator->trans('worship.validation.manual_dates_required', [], 'worship')
                ));
            }
        }
    }

    /**
     * Gère le résultat de la duplication et affiche les messages appropriés.
     */
    private function handleDuplicationResult($result, Worship $worship, $form): ?Response
    {
        if ($result->isSuccessful()) {
            $successMessage = $this->translator->trans(
                'worship.duplication.success',
                ['%count%' => $result->getSuccessCount()],
                'worship'
            );
            $this->addFlash('success', $successMessage);

            // Afficher les avertissements s'il y en a
            foreach ($result->getWarnings() as $warning) {
                $this->addFlash('warning', $warning);
            }

            return $this->redirectToRoute('app_middle_worship_index');
        }

        // Afficher les erreurs
        foreach ($result->getErrors() as $error) {
            $this->addFlash('error', $error);
        }

        return null;
    }
}
