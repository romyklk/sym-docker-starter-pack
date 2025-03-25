<?php

namespace App\DataFixtures;

use App\Entity\Address;
use App\Entity\Entite;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AddressFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Récupérer les références des entités créées dans EntiteFixtures
        $entite1 = $this->getReference(EntiteFixtures::ENTITE_1_REFERENCE, Entite::class);
        $entite2 = $this->getReference(EntiteFixtures::ENTITE_2_REFERENCE, Entite::class);
        $entite3 = $this->getReference(EntiteFixtures::ENTITE_3_REFERENCE, Entite::class);

        // Créer l'adresse 1 et la lier à l'entité 1
        $address1 = new Address();
        $address1->setStreet('123 Rue Principale')
            ->setStreet2('Appartement 4A')
            ->setPostalCode('75001')
            ->setCity('Paris')
            ->setState('Île-de-France')
            ->setCountry('France')
            ->setLatitude('48.86471')
            ->setLongitude('2.34901');
        $manager->persist($address1);

        // Lier l'adresse 1 à l'entité 1
        $entite1->setAddress($address1);
        $address1->addEntite($entite1);

        // Créer l'adresse 2 et la lier à l'entité 2
        $address2 = new Address();
        $address2->setStreet('456 Boulevard Saint-Michel')
            ->setPostalCode('69002')
            ->setCity('Lyon')
            ->setState('Rhône-Alpes')
            ->setCountry('France')
            ->setLatitude('45.76404')
            ->setLongitude('4.83566');
        $manager->persist($address2);

        // Lier l'adresse 2 à l'entité 2
        $entite2->setAddress($address2);
        $address2->addEntite($entite2);

        // Créer l'adresse 3 et la lier à l'entité 3
        $address3 = new Address();
        $address3->setStreet('789 Avenue des Champs-Élysées')
            ->setStreet2('Étage 3')
            ->setPostalCode('33000')
            ->setCity('Bordeaux')
            ->setState('Nouvelle-Aquitaine')
            ->setCountry('France')
            ->setLatitude('44.84022')
            ->setLongitude('-0.57918');
        $manager->persist($address3);

        // Lier l'adresse 3 à l'entité 3
        $entite3->setAddress($address3);
        $address3->addEntite($entite3);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            EntiteFixtures::class,
        ];
    }
}
