<?php

namespace App\Manager;

use App\Entity\GroupMember;
use App\Entity\GroupMemberList;
use App\Enum\GenderEnum;
use App\Repository\ExpenseRepository;
use App\Repository\GroupMemberListRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

class GroupMemberListManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public GroupMemberListRepository $groupMemberListRepository,
        public ExpenseRepository $expenseRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return GroupMemberList[]
     */
    public function listByGroup(GroupMember $group): array
    {
        return $this->groupMemberListRepository->listMemberByGroup($group);
    }

    public function addUserToGroup(GroupMemberList $groupMemberList): void
    {
        $tags = [
            'default',
            'priere',
            'jeune',
            'reunion',
            'formation',
            'sortie',
            'voyage',
            'conference',
            'fete',
            'anniversaire',
            'mariage',
            'deces',
            'naissance',
            'bapteme',
            'premier-communion',
            'confirmation',
            'ordination',
            'profesion-religieuse',
            'reconciliation',
            'malade',
            'deuil',
            'remerciement',
            'pardon',
        ];

        // Sélection aléatoire d'un tag (clé)
        $tag = $tags[array_rand($tags)];

        $groupMemberList->setTag($tag);
        $this->create($groupMemberList);
    }

    public function create(GroupMemberList $groupMemberList): void
    {
        if ($this->groupMemberListRepository->ifMemberIsset($groupMemberList->getGroupe(), $groupMemberList->getMember())) {
            $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_WARNING, 'app.group_member_list.action.create.warning');
        } else {
            $this->entityManager->persist($groupMemberList);
            $this->entityManager->flush();
            $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'app.group_member_list.action.create.success');
        }
    }

    public function update(GroupMemberList $groupMemberList): void
    {
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'app.group_member_list.action.update.success');
    }

    public function delete(GroupMemberList $groupMemberList): void
    {
        $this->entityManager->remove($groupMemberList);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'app.group_member_list.action.delete.success');
    }

    /**
     * @return array<string, mixed>
     */
    public function getGroupStats(GroupMember $group, ChartBuilderInterface $chartBuilder): array
    {
        $members = $this->listByGroup($group);

        $totalMembers = count($members);

        $menCount = count(array_filter($members, function ($member) {
            return GenderEnum::MAN === $member->getMember()->getGender();
        }));

        $womenCount = count(array_filter($members, function ($member) {
            return GenderEnum::WOMAN === $member->getMember()->getGender();
        }));

        $genderRatio = ($totalMembers > 0) ? ($menCount / $totalMembers) * 100 : 0;

        $activeMembers = count(array_filter($members, function ($member) {
            return $member->getMember()->isEnabled();
        }));

        $newMembers = count(array_filter($members, function ($member) {
            return $member->getCreatedAt() > new \DateTime('-30 days');
        }));

        $membershipData = $this->groupMemberListRepository->getMembershipGrowth($group);

        $membershipChart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $membershipChart->setData([
            'labels' => [
                $this->translator->trans('months.january'),
                $this->translator->trans('months.february'),
                $this->translator->trans('months.march'),
                $this->translator->trans('months.april'),
                $this->translator->trans('months.may'),
                $this->translator->trans('months.june'),
                $this->translator->trans('months.july'),
                $this->translator->trans('months.august'),
                $this->translator->trans('months.september'),
                $this->translator->trans('months.october'),
                $this->translator->trans('months.november'),
                $this->translator->trans('months.december'),
            ],
            'datasets' => [[
                'label' => $this->translator->trans('charts.member_growth'),
                'data' => $membershipData,
                'borderColor' => 'rgb(79, 70, 229)',
                'tension' => 0.4,
                'fill' => true,
                'backgroundColor' => 'rgba(79, 70, 229, 0.1)',
            ]],
        ]);

        $genderChart = $chartBuilder->createChart(Chart::TYPE_PIE);
        $genderChart->setData([
            'labels' => [
                $this->translator->trans('charts.gender.men'),
                $this->translator->trans('charts.gender.women'),
            ],
            'datasets' => [[
                'data' => [$menCount, $womenCount],
                'backgroundColor' => [
                    'rgba(79, 70, 229, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                ],
            ]],
        ]);

        return [
            'totalMembers' => $totalMembers,
            'activeMembers' => $activeMembers,
            'newMembers' => $newMembers,
            'genderRatio' => round($genderRatio),
            'membershipChart' => $membershipChart,
            'genderChart' => $genderChart,
        ];
    }
}
