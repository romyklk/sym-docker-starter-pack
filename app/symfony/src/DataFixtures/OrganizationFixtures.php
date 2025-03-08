<?php

namespace App\DataFixtures;

use App\Entity\Organization;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class OrganizationFixtures extends Fixture
{
    public const ORGANIZATION_1_REFERENCE = 'organization-1';
    public const ORGANIZATION_2_REFERENCE = 'organization-2';
    public const ORGANIZATION_3_REFERENCE = 'organization-3';

    public function load(ObjectManager $manager): void
    {
        $organization1 = new Organization();
        $organization1->setName('Église Baptiste de Paris');
        $organization1->setDescription('Une communauté chrétienne dynamique au cœur de Paris');
        $manager->persist($organization1);
        $this->addReference(self::ORGANIZATION_1_REFERENCE, $organization1);

        $organization2 = new Organization();
        $organization2->setName('Église Protestante de Lyon');
        $organization2->setDescription('Une église historique servant la communauté lyonnaise');
        $manager->persist($organization2);
        $this->addReference(self::ORGANIZATION_2_REFERENCE, $organization2);

        $organization3 = new Organization();
        $organization3->setName('Église Évangélique de Marseille');
        $organization3->setDescription('Une église moderne et accueillante sur la côte méditerranéenne');
        $manager->persist($organization3);
        $this->addReference(self::ORGANIZATION_3_REFERENCE, $organization3);

        $manager->flush();
    }
}
