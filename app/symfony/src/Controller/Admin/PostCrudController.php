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
        // === CONTENU PRINCIPAL ===
        yield FormField::addPanel('Contenu')->setIcon('fa fa-align-left');

        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('title', 'Titre');

        yield TextField::new('slug')
            ->onlyOnForms()
            ->setDisabled();

        yield TextareaField::new('shortDescription', 'Résumé')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 2]])
            ->setFormType(CKEditorType::class);

        yield TextareaField::new('content', 'Contenu')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]])
            ->setFormType(CKEditorType::class);

        yield BooleanField::new('published', 'Publié');

        // === IMAGES ===
        yield FormField::addPanel('Images')->setIcon('fa fa-image');

        yield ImageField::new('thumbnail')
            ->setLabel('Miniature')
            ->setUploadDir('public/uploads/blog/thumbnails')
            ->setBasePath('/uploads/blog/thumbnails')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);

        yield ImageField::new('mainImage')
            ->setLabel('Image principale')
            ->setUploadDir('public/uploads/blog/main')
            ->setBasePath('/uploads/blog/main')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);

        // === RELATIONS ===
        yield FormField::addPanel('Relations')->setIcon('fa fa-link');

        yield AssociationField::new('category', 'Catégorie')
            ->setCrudController(CategoryCrudController::class);

        yield AssociationField::new('tags', 'Tags')
            ->setCrudController(TagCrudController::class)
            ->setFormTypeOptions(['by_reference' => false])
            ->onlyOnForms();

        // === MÉTADONNÉES ===
        yield FormField::addPanel('Métadonnées')->setIcon('fa fa-clock');

        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis à jour le')->hideOnForm();
    }
}
