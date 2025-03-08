<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Entity\LinkRegister;
use App\Form\LinkRegisterType;
use App\Manager\LinkRegisterManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/middle/link-register', name: 'app_middle_link-register_')]
#[IsGranted('VIEW_ENTITE')]
final class LinkRegisterController extends AbstractController
{
    public function __construct(
        private readonly LinkRegisterManager $linkRegisterManager,
        private readonly TranslatorInterface $translator,
        private readonly PaginatorInterface $paginator,
    ) {}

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

        // Get filter parameters
        $status = $request->query->get('status', 'all');
        $page = $request->query->getInt('page', 1);

        // Get links with filter and pagination
        $links = $this->linkRegisterManager->listByOrganization($user);

        // Filter by status if needed
        if ($status === 'active') {
            $links = array_filter($links, function ($link) {
                return $link->getExpireDate() > new \DateTime();
            });
        } elseif ($status === 'expired') {
            $links = array_filter($links, function ($link) {
                return $link->getExpireDate() <= new \DateTime();
            });
        }

        // Convert to array and reindex
        $links = array_values($links);

        // Create paginator
        $pagination = $this->paginator->paginate(
            $links,
            $page,
            10, // Nombre d'éléments par page
            [
                'defaultSortFieldName' => 'expireDate',
                'defaultSortDirection' => 'desc'
            ]
        );

        return $this->render('middle/link-register/list.html.twig', [
            'pagination' => $pagination,
            'form' => $form->createView(),
            'currentStatus' => $status
        ]);
    }
}
