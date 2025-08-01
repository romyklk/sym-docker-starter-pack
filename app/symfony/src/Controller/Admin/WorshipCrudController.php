<?php

namespace App\Controller\Admin;

use App\Entity\Worship;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Worship>
 */
class WorshipCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Worship::class;
    }

    public function configureFields(string $pageName): iterable
    {
        // === INFORMATIONS GÉNÉRALES ===
        yield FormField::addPanel('Informations générales')->setIcon('fa fa-church');

        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('name', 'Nom du culte');
        yield TextField::new('subtitle', 'Sous-titre')->hideOnIndex();
        yield DateTimeField::new('startDate', 'Début');
        yield DateTimeField::new('endDate', 'Fin');

        // === DÉTAILS ===
        yield FormField::addPanel('Détails')->setIcon('fa fa-align-left');

        yield TextEditorField::new('description', 'Description')->hideOnIndex();
        yield TextField::new('theme', 'Thème')->hideOnIndex();
        yield TextField::new('subtheme', 'Sous-thème')->hideOnIndex();
        yield TextField::new('speaker', 'Intervenant');
        yield TextField::new('leader', 'Leader');
        yield IntegerField::new('estimatedMembers', 'Participants estimés');

        // === PHOTOS ===
        yield FormField::addPanel('Photos')->setIcon('fa fa-image');

        yield ImageField::new('speakerPhoto')
            ->setLabel('Photo intervenant')
            ->setUploadDir('public/uploads/worship')
            ->setBasePath('/uploads/worship')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);

        yield ImageField::new('leaderPhoto')
            ->setLabel('Photo leader')
            ->setUploadDir('public/uploads/worship')
            ->setBasePath('/uploads/worship')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);

        // === RELATIONS ===
        yield FormField::addPanel('Relations')->setIcon('fa fa-link');

        yield AssociationField::new('createdBy', 'Créé par');
        yield AssociationField::new('entity', 'Entité');

        // === MÉTADONNÉES ===
        yield FormField::addPanel('Métadonnées')->setIcon('fa fa-clock');

        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis à jour le')->hideOnForm();
    }
}
