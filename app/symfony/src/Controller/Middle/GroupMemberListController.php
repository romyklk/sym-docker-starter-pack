<?php

namespace App\Controller\Middle;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/group-member-list', name: 'app_middle_group-member-list_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberListController extends AbstractController
{
    public function __construct()
    {
    }

    #[Route('/list', name: 'list')]
    public function list(): Response
    {
        return $this->render('middle/group-member-list/list.html.twig');
    }
}