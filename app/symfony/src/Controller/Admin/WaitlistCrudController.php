<?php

namespace App\Controller\Admin;

use App\Entity\Waitlist;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;

/**
 * @extends AbstractCrudController<Waitlist>
 */
class WaitlistCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Waitlist::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $emailOperator = Action::new('emailOperator', 'E-mail personnalisé', 'fa fa-envelope')
            ->linkToRoute('app_email_operator', function (Waitlist $waitlist) {
                return [
                    'entity' => $waitlist->getId(),
                    'entityClass' => 'waitlist',
                ];
            });

        return $actions
            ->add(Crud::PAGE_INDEX, $emailOperator)
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            EmailField::new('email'),
            DateTimeField::new('createdAt', 'Créé le')->onlyOnIndex(),
        ];
    }
}
