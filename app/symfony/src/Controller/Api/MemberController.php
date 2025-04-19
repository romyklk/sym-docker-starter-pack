<?php

namespace App\Controller\Api;

use App\Entity\Entite;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class MemberController extends AbstractController
{
    #[Route('/api/members-by-entite/{id}', name: 'admin_members_by_entite')]
    public function getMembersByEntite(EntityManagerInterface $em, Entite $entite): JsonResponse
    {
        $members = $em->getRepository(User::class)->findBy(['entite' => $entite]);

        $data = array_map(function (User $member) {
            return [
                'id' => $member->getId(),
                'name' => $member->getUserIdentifier(),
            ];
        }, $members);

        return $this->json($data);
    }
}
