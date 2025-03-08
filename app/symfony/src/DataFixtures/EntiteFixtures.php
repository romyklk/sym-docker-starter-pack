<?php

namespace App\DataFixtures;

use App\Entity\Entite;
use App\Entity\Organization;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class EntiteFixtures extends Fixture implements DependentFixtureInterface
{
    public const ENTITE_1_REFERENCE = 'entite-1';
    public const ENTITE_2_REFERENCE = 'entite-2';
    public const ENTITE_3_REFERENCE = 'entite-3';

    public function load(ObjectManager $manager): void
    {
        $entite1 = new Entite();
        $entite1->setName('Département Jeunesse Paris');
        $entite1->setSolde(5000.0);
        $entite1->setOrganization($this->getReference(OrganizationFixtures::ORGANIZATION_1_REFERENCE, Organization::class));
        $manager->persist($entite1);
        $this->addReference(self::ENTITE_1_REFERENCE, $entite1);

        $entite2 = new Entite();
        $entite2->setName('Chorale Lyon');
        $entite2->setSolde(3500.0);
        $entite2->setOrganization($this->getReference(OrganizationFixtures::ORGANIZATION_2_REFERENCE, Organization::class));
        $manager->persist($entite2);
        $this->addReference(self::ENTITE_2_REFERENCE, $entite2);

        $entite3 = new Entite();
        $entite3->setName('Ministère des Femmes Marseille');
        $entite3->setSolde(4200.0);
        $entite3->setOrganization($this->getReference(OrganizationFixtures::ORGANIZATION_3_REFERENCE, Organization::class));
        $manager->persist($entite3);
        $this->addReference(self::ENTITE_3_REFERENCE, $entite3);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            OrganizationFixtures::class,
        ];
    }
}
