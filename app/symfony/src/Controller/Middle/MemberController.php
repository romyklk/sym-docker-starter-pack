<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Form\AddMemberType;
use App\Manager\MemberManager;
use App\Repository\UserRepository;
use App\Service\HashIdService;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('middle/member', name: 'app_middle_member_')]
#[IsGranted('VIEW_ENTITE')]
final class MemberController extends AbstractController
{
    public function __construct(
        private readonly MemberManager $memberManager,
        private readonly EntityManagerInterface $entityManager,
        private readonly MailerService $mailerService,
        private readonly UserRepository $userRepository,
        private readonly HashIdService $hashIdService,
    ) {
    }

    #[Route('/add', name: 'add')]
    public function index(Request $request): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $member = new User();
        $form = $this->createForm(AddMemberType::class, $member);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->memberManager->createFromMember($member, $user);

            if ($result['success']) {
                try {
                    $this->mailerService->send(
                        'Bienvenue sur Church Manager',
                        'no-reply@church-manager.com',
                        $member->getEmail(),
                        'emails/create_member_account.html.twig',
                        [
                            'member' => $member,
                            'password' => $result['password'],
                        ]
                    );
                    $this->addFlash('success', 'Le membre a bien été ajouté et un email avec ses identifiants lui a été envoyé');
                } catch (\Exception $e) {
                    // Le membre est créé mais l'email n'a pas pu être envoyé
                    $this->addFlash('warning', 'Le membre a été créé mais l\'envoi de l\'email a échoué. Mot de passe temporaire : '.$result['password']);
                }
            } else {
                $this->addFlash('error', $result['message']);

                return $this->render('middle/member/add.html.twig', [
                    'form' => $form->createView(),
                ]);
            }

            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/member/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/list', name: 'list')]
    public function list(): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $members = $this->memberManager->listByEntite($user);

        return $this->render('middle/member/list.html.twig', [
            'members' => $members,
            'hashIdService' => $this->hashIdService,
        ]);
    }

    #[Route('/show/{hash}', name: 'show', methods: ['GET'])]
    public function show(string $hash): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $id = $this->hashIdService->decode($hash);
        if (null === $id) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $member = $this->userRepository->find($id);
        if (!$member) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$this->memberManager->canViewMember($currentUser, $member)) {
            $this->addFlash('error', 'Veuillez contacter votre admin');

            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/member/show.html.twig', [
            'member' => $member,
            'hashIdService' => $this->hashIdService,
        ]);
    }

    #[Route('/edit/{hash}', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(string $hash, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $id = $this->hashIdService->decode($hash);
        if (null === $id) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $member = $this->userRepository->find($id);
        if (!$member) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$this->memberManager->canViewMember($currentUser, $member)) {
            $this->addFlash('error', 'Veuillez contacter votre admin');

            return $this->redirectToRoute('app_middle_member_list');
        }

        $form = $this->createForm(AddMemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->entityManager->flush();
                $this->addFlash('success', 'Le membre a été modifié avec succès');

                return $this->redirectToRoute('app_middle_member_show', ['hash' => $hash]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la modification du membre');
            }
        }

        return $this->render('middle/member/edit.html.twig', [
            'form' => $form->createView(),
            'member' => $member,
        ]);
    }
}
