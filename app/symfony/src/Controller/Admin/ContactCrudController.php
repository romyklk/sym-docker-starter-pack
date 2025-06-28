<?php

namespace App\Controller\Admin;

use App\Entity\Contact;
use App\Repository\EmailOperatorRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Contact>
 */
class ContactCrudController extends AbstractCrudController
{
    public function __construct(public EmailOperatorRepository $emailOperatorRepository)
    {
    }

    public function configureActions(Actions $actions): Actions
    {
        $emailOperator = Action::new('emailOperator', 'E-mail personnalisé', 'fa fa-envelope')
            ->linkToRoute('app_email_operator', function (Contact $contact) {
                return [
                    'entity' => $contact->getId(),
                    'entityClass' => 'contact',
                ];
            });

        return $actions
            ->add(Crud::PAGE_INDEX, $emailOperator)
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public static function getEntityFqcn(): string
    {
        return Contact::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            TextField::new('firstName', 'Prénom'),
            TextField::new('lastName', 'Nom'),
            EmailField::new('email'),
            TextField::new('number', 'Téléphone')->hideOnIndex(),
            TextField::new('serviceType', 'Type de service')->hideOnIndex(),
            TextEditorField::new('message')->hideOnIndex(),
            BooleanField::new('privacyAccepted', 'RGPD accepté'),
            DateTimeField::new('createdAt', 'Créé le')->onlyOnIndex(),
        ];
    }
}
