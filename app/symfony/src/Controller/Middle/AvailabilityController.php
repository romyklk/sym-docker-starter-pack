<?php

namespace App\Controller\Middle;

use App\Entity\Availability;
use App\Entity\Meeting;
use App\Entity\User;
use App\Form\AvailabilityFilterType;
use App\Form\AvailabilityType;
use App\Form\DuplicateAvailabilityType;
use App\Manager\AvailabilityManager;
use App\Security\Voter\AccessVoter;
use App\Service\Availability\DuplicateOrchestratorService;
use App\Service\Availability\DuplicationResult;
use App\Service\Availability\QuotaManagerService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('middle/availability/{_locale}', name: 'app_middle_availability_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
#[IsGranted('VIEW_ENTITE')]
final class AvailabilityController extends AbstractController
{
    private const ITEMS_PER_PAGE = 20;

    public function __construct(
        private readonly AvailabilityManager $availabilityManager,
        private readonly PaginatorInterface $paginator,
        private readonly DuplicateOrchestratorService $duplicateOrchestrator,
        private readonly QuotaManagerService $quotaManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    private function getAccessLevel(AccessVoter $accessVoter): string
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.invalid_user', [], 'messages'));
        }

        return match (true) {
            $accessVoter->canViewMiddle($currentUser) => 'middle',
            $accessVoter->canViewLeadership($currentUser) => 'leadership',
            default => '',
        };
    }

    #[Route('/', name: 'index', methods: ['GET'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function index(
        Request $request,
        AccessVoter $accessVoter,
        #[MapQueryParameter] int $page = 1,
    ): Response {
        $currentUser = $this->getUser();

        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        $userEntite = $currentUser->getEntite();

        // Créer le formulaire de filtrage
        $filterForm = $this->createForm(AvailabilityFilterType::class, null, [
            'method' => 'GET',
            'csrf_protection' => false,
        ]);
        $filterForm->handleRequest($request);

        // Extraire les paramètres de requête pour la navigation et le filtrage
        $filters = $this->availabilityManager->extractFiltersFromRequest($request);

        // Récupérer le QueryBuilder filtré avec recherche
        $queryBuilder = $this->availabilityManager->createFilteredQueryBuilder($userEntite, $filters);

        // Appliquer la pagination via le contrôleur
        $availabilities = $this->paginator->paginate(
            $queryBuilder,
            $page,
            self::ITEMS_PER_PAGE,
            [
                'defaultSortFieldName' => 'a.'.($filters['sort'] ?? 'dateStart'),
                'defaultSortDirection' => strtoupper($filters['direction'] ?? 'desc'),
                'sortDirectionParameterName' => 'direction',
                'sortFieldParameterName' => 'sort',
            ]
        );

        // Récupérer les paramètres pour la vue
        $queryParams = $this->availabilityManager->createQueryParametersMap($request);

        return $this->render('middle/availability/index.html.twig', [
            'availabilities' => $availabilities,
            'queryParams' => $queryParams,
            'filterForm' => $filterForm,
            'currentStatus' => $queryParams['status'] ?? 'all',
            'currentSort' => $queryParams['sort'] ?? 'dateStart',
            'currentDirection' => $queryParams['direction'] ?? 'desc',
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function new(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        $availability = new Availability();
        $availability->setEntite($currentUser->getEntite());
        $availability->setCreatedBy($currentUser);

        $form = $this->createForm(AvailabilityType::class, $availability, [
            'is_edit_mode' => false,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'availability_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->availabilityManager->create($availability);

            return $this->redirectToRoute('app_middle_availability_index');
        }

        return $this->render('middle/availability/new.html.twig', [
            'availability' => $availability,
            'form' => $form,
            'returnParams' => $this->availabilityManager->createQueryParametersMap($request),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function show(Request $request, Availability $availability, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User || $availability->getEntite() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        return $this->render('middle/availability/show.html.twig', [
            'availability' => $availability,
            'returnParams' => $this->availabilityManager->createQueryParametersMap($request),
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function edit(Request $request, Availability $availability, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User || $availability->getEntite() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        $form = $this->createForm(AvailabilityType::class, $availability, [
            'is_edit_mode' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'availability_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->availabilityManager->update($availability);

            return $this->redirectToRoute('app_middle_availability_index');
        }

        return $this->render('middle/availability/edit.html.twig', [
            'availability' => $availability,
            'form' => $form,
            'returnParams' => $this->availabilityManager->createQueryParametersMap($request),
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function delete(Request $request, Availability $availability, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User || $availability->getEntite() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        if ($this->isCsrfTokenValid('delete'.$availability->getId(), $request->request->get('_token'))) {
            $this->availabilityManager->delete($availability);
        }

        return $this->redirectToRoute('app_middle_availability_index');
    }

    #[Route('/meeting/{id}/availabilities', name: 'by_meeting', methods: ['GET'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function getByMeeting(Request $request, Meeting $meeting, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User || $meeting->getEntite() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        $availabilities = $this->availabilityManager->getByMeeting($meeting->getId());

        return $this->render('middle/availability/by_meeting.html.twig', [
            'availabilities' => $availabilities,
            'meeting' => $meeting,
            'returnParams' => $this->availabilityManager->createQueryParametersMap($request),
        ]);
    }

    #[Route('/user/{id}/availabilities', name: 'user_availabilities', methods: ['GET'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function getUserAvailabilities(
        Request $request,
        #[MapEntity] User $user,
        AccessVoter $accessVoter,
    ): Response {
        $currentUser = $this->getUser();

        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        if ($user->getEntite() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        $availabilities = $this->availabilityManager->getUserAvailabilities($user);

        return $this->render('middle/availability/user_availabilities.html.twig', [
            'availabilities' => $availabilities,
            'user' => $user,
            'returnParams' => $this->availabilityManager->createQueryParametersMap($request),
        ]);
    }

    #[Route('/{id}/duplicate', name: 'duplicate', methods: ['GET', 'POST'])]
    #[IsGranted('AVAILABILITY_ADMIN_VIEW')]
    public function duplicate(Request $request, Availability $availability, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User || $availability->getEntite() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException($this->translator->trans('app.error.access_denied', [], 'messages'));
        }

        $entite = $availability->getEntite();

        // Récupérer les informations de quota
        $quotaInfo = $this->quotaManager->getQuotaInfo($entite);

        $form = $this->createForm(DuplicateAvailabilityType::class, null, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'duplicate_availability_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $formData = $form->getData();

            // Validation personnalisée des champs de récurrence
            $this->validateRecurrenceFields($form, $formData);

            // Si le formulaire est valide après nos validations personnalisées
            if ($form->isValid()) {
                // Calculer le nombre estimé de duplications
                $estimatedDuplications = $this->duplicateOrchestrator->estimateDuplicationCount($availability, $formData);

                // Vérifier le quota avant duplication
                if (!$this->quotaManager->canDuplicate($entite, $estimatedDuplications)) {
                    $maxDuplicatable = $this->quotaManager->getMaxDuplicatable($entite, $estimatedDuplications);

                    if (0 === $maxDuplicatable) {
                        $this->addFlash('error', $this->translator->trans(
                            'availability.quota.exhausted',
                            ['%remaining%' => $quotaInfo['remaining']],
                            'availability'
                        ));

                        return $this->render('middle/availability/duplicate.html.twig', [
                            'availability' => $availability,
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

                        return $this->render('middle/availability/duplicate.html.twig', [
                            'availability' => $availability,
                            'form' => $form,
                            'quotaInfo' => $quotaInfo,
                            'canDuplicate' => false,
                        ]);
                    }
                }

                $result = $this->duplicateOrchestrator->processDuplication($availability, $formData);

                // Si duplication réussie, consommer le quota
                if ($result->isSuccessful()) {
                    $actualDuplications = $result->getSuccessCount();
                    $this->quotaManager->consumeQuota($entite, $actualDuplications);
                }

                $response = $this->handleDuplicationResult($result, $availability, $form);
                if (null !== $response) {
                    return $response;
                }

                // Redirection seulement si pas d'erreurs
                if ($result->isSuccessful() && empty($result->getErrors())) {
                    return $this->redirectToRoute('app_middle_availability_index');
                }
            }
        }

        return $this->render('middle/availability/duplicate.html.twig', [
            'availability' => $availability,
            'form' => $form,
            'quotaInfo' => $quotaInfo,
            'canDuplicate' => $quotaInfo['remaining'] > 0,
        ]);
    }

    /**
     * Gère le résultat de la duplication et ajoute les messages flash appropriés.
     */
    private function handleDuplicationResult(DuplicationResult $result, Availability $availability, FormInterface $form): ?Response
    {
        $entite = $availability->getEntite();
        $quotaInfo = $this->quotaManager->getQuotaInfo($entite);

        // Gestion des erreurs de validation
        if (!empty($result->getValidationErrors())) {
            foreach ($result->getValidationErrors() as $error) {
                $this->addFlash('error', $error);
            }

            return $this->render('middle/availability/duplicate.html.twig', [
                'availability' => $availability,
                'form' => $form,
                'quotaInfo' => $quotaInfo,
                'canDuplicate' => $quotaInfo['remaining'] > 0,
            ]);
        }

        // Gestion des erreurs de duplication
        if (!empty($result->getErrors())) {
            foreach ($result->getErrors() as $error) {
                $this->addFlash('warning', $error);
            }

            // Rester sur la page pour afficher les erreurs
            return $this->render('middle/availability/duplicate.html.twig', [
                'availability' => $availability,
                'form' => $form,
                'quotaInfo' => $quotaInfo,
                'canDuplicate' => $quotaInfo['remaining'] > 0,
            ]);
        }

        // Gestion des messages de succès (seulement s'il n'y a pas d'erreurs)
        if ($result->getSuccessCount() > 0) {
            $message = $this->translator->trans(
                'availability.messages.success.duplicated',
                ['%count%' => $result->getSuccessCount()],
                'availability'
            );
            $this->addFlash('success', $message);
        }

        return null;
    }

    /**
     * Valide les champs de récurrence et ajoute les erreurs aux champs concernés.
     *
     * @param array<string, mixed> $formData
     */
    private function validateRecurrenceFields(FormInterface $form, array $formData): void
    {
        $selectionMode = $formData['selectionMode'] ?? null;

        if ('recurrence' === $selectionMode) {
            // Validation du type de récurrence - vérifier que ce n'est pas vide ou placeholder
            $recurrenceType = $formData['recurrenceType'] ?? null;
            if (empty($recurrenceType)) {
                $form->get('recurrenceType')->addError(new FormError(
                    $this->translator->trans('availability.messages.error.missing_recurrence_type', [], 'availability')
                ));
            }

            // Validation du jour de la semaine - vérifier que c'est un entier valide (0-6)
            $recurrenceDay = $formData['recurrenceDay'] ?? null;
            if (null === $recurrenceDay || '' === $recurrenceDay || !is_numeric($recurrenceDay) || $recurrenceDay < 0 || $recurrenceDay > 6) {
                $form->get('recurrenceDay')->addError(new FormError(
                    $this->translator->trans('availability.messages.error.missing_recurrence_day', [], 'availability')
                ));
            }

            // Validation de la date de début
            if (!isset($formData['recurrenceStartDate']) || !$formData['recurrenceStartDate'] instanceof \DateTimeInterface) {
                $form->get('recurrenceStartDate')->addError(new FormError(
                    $this->translator->trans('availability.messages.error.missing_start_date', [], 'availability')
                ));
            }

            // Validation de la date de fin
            if (!isset($formData['recurrenceEndDate']) || !$formData['recurrenceEndDate'] instanceof \DateTimeInterface) {
                $form->get('recurrenceEndDate')->addError(new FormError(
                    $this->translator->trans('availability.messages.error.missing_end_date', [], 'availability')
                ));
            }
        } elseif ('manual' === $selectionMode) {
            // Validation pour la sélection manuelle
            if (empty($formData['selectedDates'])) {
                $form->get('selectedDates')->addError(new FormError(
                    $this->translator->trans('availability.messages.error.no_dates_selected', [], 'availability')
                ));
            }
        }
    }
}
