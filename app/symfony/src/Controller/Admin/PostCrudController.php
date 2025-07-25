<?php

namespace App\Controller\Admin;

use App\Entity\Post;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use FOS\CKEditorBundle\Form\Type\CKEditorType;

/**
 * @extends AbstractCrudController<Post>
 */
class PostCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Post::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Article')
            ->setEntityLabelInPlural('Articles')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addPanel('Contenu');

        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('title', 'Titre');
        yield TextField::new('slug')->onlyOnForms()->setDisabled();
        yield TextareaField::new('shortDescription', 'Résumé')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 2]])
            ->setFormType(CKEditorType::class)
        ;
        yield TextareaField::new('content', 'Contenu')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]])
            ->setFormType(CKEditorType::class);

        yield BooleanField::new('published', 'Publié');

        yield FormField::addPanel('Images');

        yield ImageField::new('thumbnailFile')
            ->setLabel('Miniature')
            ->setUploadDir('public/uploads/blog/thumbnails')
            ->setBasePath('/uploads/blog/thumbnails')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);

        yield ImageField::new('mainImageFile')
            ->setLabel('Image principale')
            ->setUploadDir('public/uploads/blog/main')
            ->setBasePath('/uploads/blog/main')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);

        yield FormField::addPanel('Relations');

        yield AssociationField::new('category', 'Catégorie')
            ->setCrudController(CategoryCrudController::class);

        yield AssociationField::new('tags', 'Tags')
            ->setCrudController(TagCrudController::class)
            ->setFormTypeOptions(['by_reference' => false])
            ->onlyOnForms();

        yield FormField::addPanel('Métadonnées');
        yield DateTimeField::new('createdAt')->hideOnForm();
        yield DateTimeField::new('updatedAt')->hideOnForm();
    }
}
