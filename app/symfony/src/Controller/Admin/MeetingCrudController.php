<?php

namespace App\Controller\Admin;

use App\Entity\Meeting;
use App\Enum\GenderEnum;
use App\Enum\MeetingModeEnum;
use App\Enum\MeetingStatusEnum;
use App\Enum\MeetingTypeEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Meeting>
 */
class MeetingCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Meeting::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            ChoiceField::new('gender')
                ->setChoices(GenderEnum::cases())
                ->autocomplete()
                ->onlyWhenCreating(),
            AssociationField::new('entite')
                ->setFormTypeOptions([
                    'attr' => ['data-controller' => 'dependent-select'],
                ]),
            AssociationField::new('member')
                ->setFormTypeOptions([
                    'attr' => ['data-dependent-target' => 'memberSelect'],
                ])
                ->setFormTypeOption('choices', []),
            IntegerField::new('numberOfPeople', 'app.admin.meeting.number_of_people'),
            TextField::new('firstName', 'app.admin.meeting.first_name'),
            TextField::new('lastName', 'app.admin.meeting.last_name'),
            TextField::new('email', 'app.admin.meeting.email'),
            TextField::new('phone', 'app.admin.meeting.phone'),
            ChoiceField::new('status', 'app.admin.meeting.status')
                ->setChoices(MeetingStatusEnum::cases())->autocomplete(),
            ChoiceField::new('mode', 'app.admin.meeting.mode')
                ->setChoices(MeetingModeEnum::cases())->autocomplete(),
            ChoiceField::new('type', 'app.admin.meeting.type')
                ->setChoices(MeetingTypeEnum::cases())->autocomplete(),
            TextEditorField::new('description'),
        ];
    }
}
