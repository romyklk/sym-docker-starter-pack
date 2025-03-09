<?php

namespace App\DataFixtures;

use App\Entity\CategoryFonction;
use App\Entity\Fonction;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFonctionFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Create CategoryFonction examples
        $categories = [
            [
                'name' => 'Direction',
                'functions' => [
                    ['name' => 'Pasteur Principal', 'description' => 'Responsable spirituel principal de l\'église'],
                    ['name' => 'Pasteur Assistant', 'description' => 'Assiste le pasteur principal dans ses fonctions']
                ]
            ],
            [
                'name' => 'Administration',
                'functions' => [
                    ['name' => 'Secrétaire', 'description' => 'Gestion administrative et correspondance'],
                    ['name' => 'Trésorier', 'description' => 'Gestion des finances de l\'église']
                ]
            ],
            [
                'name' => 'Musique',
                'functions' => [
                    ['name' => 'Chef de Choeur', 'description' => 'Direction de la chorale'],
                    ['name' => 'Musicien', 'description' => 'Accompagnement musical des services']
                ]
            ],
            [
                'name' => 'Enseignement',
                'functions' => [
                    ['name' => 'Enseignant École du Dimanche', 'description' => 'Formation spirituelle des enfants'],
                    ['name' => 'Responsable Formation', 'description' => 'Coordination des programmes d\'enseignement']
                ]
            ],
            [
                'name' => 'Service',
                'functions' => [
                    ['name' => 'Accueil', 'description' => 'Accueil et orientation des visiteurs'],
                    ['name' => 'Technique', 'description' => 'Gestion du matériel audio/vidéo']
                ]
            ]
        ];

        foreach ($categories as $categoryData) {
            $category = new CategoryFonction();
            $category->setName($categoryData['name']);
            
            $manager->persist($category);

            // Create associated functions
            foreach ($categoryData['functions'] as $functionData) {
                $function = new Fonction();
                $function->setName($functionData['name']);
                $function->setDescription($functionData['description']);
                $function->setCategory($category);
                
                $manager->persist($function);
            }
        }

        $manager->flush();
    }
}
