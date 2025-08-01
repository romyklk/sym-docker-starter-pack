<?php

namespace App\Controller\Admin;

use App\Entity\Invite;
use App\Enum\GenderEnum;
use App\Enum\RoleInviteEnum;
use App\Enum\TypeInviteEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TelephoneField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Invite>
 */
class InviteCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Invite::class;
    }

    public function configureFields(string $pageName): iterable
    {
        // === INFORMATIONS PERSONNELLES ===
        yield FormField::addPanel('Informations personnelles')->setIcon('fa fa-user');

        yield IdField::new('id')->onlyOnIndex();

        yield ChoiceField::new('gender', 'Genre')
            ->setChoices(array_combine(
                array_map(fn ($e) => $e->value, GenderEnum::cases()),
                GenderEnum::cases()
            ));

        yield TextField::new('lastName', 'Nom');
        yield TextField::new('firstName', 'Prénom');
        yield EmailField::new('email')->hideOnIndex();
        yield TelephoneField::new('phone', 'Téléphone')->hideOnIndex();

        // === INFORMATION D'INVITATION ===
        yield FormField::addPanel('Détails de l\'invitation')->setIcon('fa fa-id-badge');

        yield ChoiceField::new('role', 'Rôle')
            ->setChoices(array_combine(
                array_map(fn ($e) => $e->value, RoleInviteEnum::cases()),
                RoleInviteEnum::cases()
            ));

        yield ChoiceField::new('type', 'Type de participation')
            ->setChoices(array_combine(
                array_map(fn ($e) => $e->value, TypeInviteEnum::cases()),
                TypeInviteEnum::cases()
            ));

        // === RELATIONS ===
        yield FormField::addPanel('Relations')->setIcon('fa fa-link');

        yield AssociationField::new('worship', 'Culte');
        yield AssociationField::new('createdBy', 'Créé par')->hideOnIndex();

        // === MÉTADONNÉES ===
        yield FormField::addPanel('Métadonnées')->setIcon('fa fa-clock');

        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis à jour le')->hideOnForm();
    }
}
