<?php

namespace App\Twig\Components;

use App\Manager\MemberManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class MemberList
{
    use DefaultActionTrait;

    public $membersList = [];

    public function __construct(
        private MemberManager $memberManager,
        private Security $security,
        private PaginatorInterface $paginator,
        private RequestStack $requestStack,
    ) {}

    public function mount(): void
    {
        $user = $this->security->getUser();
      /*   if (!$user instanceof User) {
            return;
        } */
        $request = $this->requestStack->getCurrentRequest();

        $this->membersList = $this->paginator->paginate(
            $this->memberManager->listByEntite($user),
            $request->query->getInt('page', 1),
            5 
        );
    }
}
