<?php

namespace App\Manager;

use App\Entity\CategoryFonction;
use App\Entity\Entite;
use App\Entity\User;
use App\Repository\CategoryFonctionRepository;
use App\Repository\UserRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class Departmentmanager extends BaseManager
{
    public function __construct(
        private readonly CategoryFonctionRepository $categoryFonctionRepository,
        private readonly UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        TranslatorInterface $translator,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return CategoryFonction[]
     */
    public function getAllCategoryFonction(User $user): array
    {
        return $this->categoryFonctionRepository->getAllCategoryFonction($user);
    }

    /**
     * @return User[]
     */
    public function getAllMemberByCategoryFonction(CategoryFonction $categoryFonction, Entite $entite): array
    {
        return $this->userRepository->getAllMemberByCategoryFonction($categoryFonction, $entite);
    }
}
