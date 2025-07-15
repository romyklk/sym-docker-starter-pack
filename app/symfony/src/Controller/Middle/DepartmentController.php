<?php

declare(strict_types=1);

namespace App\Controller\Middle;

use App\Entity\CategoryFonction;
use App\Entity\User;
use App\Manager\Departmentmanager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/department/{_locale}', name: 'app_middle_department_')]
#[IsGranted('VIEW_ENTITE')]
class DepartmentController extends AbstractController
{
    public function __construct(private readonly Departmentmanager $departmentmanager)
    {
    }

    #[Route('/list', name: 'list')]
    public function list(): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        return $this->render('middle/department/list.html.twig', [
            'categoryFonctions' => $this->departmentmanager->getAllCategoryFonction($user),
        ]);
    }

    #[Route('/{id}', name: 'show')]
    public function show(CategoryFonction $categoryFonction): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        return $this->render('middle/department/show.html.twig', [
            'members' => $this->departmentmanager->getAllMemberByCategoryFonction($categoryFonction, $user->getEntite()),
        ]);
    }
}
