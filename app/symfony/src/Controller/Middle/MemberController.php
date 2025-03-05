<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Form\AddMemberType;
use App\Manager\MemberManager;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('middle/member', name: 'app_middle_member_')]
final class MemberController extends AbstractController
{
    public function __construct(
        private readonly MemberManager $memberManager,
        private readonly EntityManagerInterface $entityManager,
        private readonly MailerService $mailerService,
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
            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->redirectToRoute('app_middle_member_list');
            }
            $result = $this->memberManager->createFromMember($member, $currentUser);

            if (!$result['success']) {
                $this->addFlash('error', $result['message']);

                return $this->render('middle/member/add.html.twig', [
                    'form' => $form->createView(),
                ]);
            }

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
                $this->addFlash('warning', 'Le membre a été créé mais l\'envoi de l\'email a échoué. Mot de passe temporaire : '.$result['password']);
            }

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_middle_member_list'),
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
        ]);
    }

    #[Route('/show/{id}', name: 'show', methods: ['GET'])]
    public function show(#[MapEntity] User $member): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            $this->addFlash('error', $result['message']);

            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/member/show.html.twig', [
            'member' => $result['member'],
        ]);
    }

    #[Route('/edit/{id}', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(#[MapEntity] User $member, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            $this->addFlash('error', $result['message']);

            return $this->redirectToRoute('app_middle_member_list');
        }

        $member = $result['member'];
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $isCurrentUser = $member->getId() === $currentUser->getId();

        $form = $this->createForm(AddMemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                if ($isCurrentUser) {
                    // On sauvegarde d'abord les modifications
                    $this->entityManager->flush();
                    // On retire le File avant la mise en session
                    $member->setPictureFile(null);
                    // On recharge l'entité depuis la BDD
                    $this->entityManager->refresh($member);
                } else {
                    $this->entityManager->flush();
                }

                $this->addFlash('success', 'Le membre a été modifié avec succès');

                return $this->redirectToRoute('app_middle_member_show', ['id' => $member->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la modification du membre');
            }
        }

        return $this->render('middle/member/edit.html.twig', [
            'form' => $form->createView(),
            'member' => $result['member'],
        ]);
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['GET'])]
    public function delete(#[MapEntity] User $member): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            $this->addFlash('error', $result['message']);

            return $this->redirectToRoute('app_middle_member_list');
        }

        $this->memberManager->deleteMember($result['member']);

        $this->addFlash('success', 'Le membre a été supprimé avec succès');

        return $this->redirectToRoute('app_middle_member_list');
    }
}
