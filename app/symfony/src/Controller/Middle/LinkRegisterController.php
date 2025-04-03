<?php

namespace App\Controller\Middle;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Form\LinkRegisterType;
use App\Manager\LinkRegisterManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/middle/link-register', name: 'app_middle_link-register_')]
#[IsGranted('VIEW_ENTITE')]
final class LinkRegisterController extends AbstractController
{
    public function __construct(
        private readonly LinkRegisterManager $linkRegisterManager,
        private readonly TranslatorInterface $translator,
        private readonly PaginatorInterface $paginator,
    ) {
    }

    #[Route('/list', name: 'list')]
    public function list(Request $request): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException($this->translator->trans('app.link-register.flash.error.access_denied'));
        }

        $linkRegister = new LinkRegister();
        $form = $this->createForm(LinkRegisterType::class, $linkRegister);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $linkRegister->setUser($user);
            $this->linkRegisterManager->create($linkRegister);
            $this->addFlash('success', $this->translator->trans('app.link-register.flash.created'));

            return $this->redirectToRoute('app_middle_link-register_list');
        }

        $filters = [
            'status' => $request->query->get('status', 'all'),
            'sort' => $request->query->get('sort', 'date_desc'),
        ];

        // Récupération des liens filtrés
        $links = $this->linkRegisterManager->getFilteredLinks($user, $filters);

        $pagination = $this->paginator->paginate(
            $links,
            $request->query->getInt('page', 1),
            10,
            [
                'defaultSortFieldName' => 'expireDate',
                'defaultSortDirection' => 'desc',
            ]
        );

        return $this->render('middle/link-register/list.html.twig', [
            'pagination' => $pagination,
            'form' => $form->createView(),
            'currentStatus' => $filters['status'],
            'currentSort' => $filters['sort'],
        ]);
    }
}
