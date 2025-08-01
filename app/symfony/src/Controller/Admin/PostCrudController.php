<?php

namespace App\Controller\Admin;

use App\Entity\Post;
use App\Service\Translation\PostTranslatableService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @extends AbstractCrudController<Post>
 */
class PostCrudController extends AbstractCrudController
{
    public function __construct(
        private PostTranslatableService $postTranslatableService,
    ) {
    }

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

    public function configureActions(Actions $actions): Actions
    {
        $translateAction = Action::new('translate', 'Traduire', 'fa fa-language')
            ->linkToCrudAction('translate')
            ->displayIf(fn ($entity) => $entity instanceof Post);

        return $actions
            ->add(Crud::PAGE_DETAIL, $translateAction)
            ->add(Crud::PAGE_INDEX, $translateAction);
    }

    public function configureFields(string $pageName): iterable
    {
        // === LANGUE ===
        yield FormField::addPanel('Langue')->setIcon('fa fa-language');

        yield ChoiceField::new('locale', 'Langue')
            ->setChoices([
                'Français' => 'fr',
                'English' => 'en',
            ])
            ->renderExpanded(false)
            ->onlyOnForms();

        // === CONTENU PRINCIPAL ===
        yield FormField::addPanel('Contenu')->setIcon('fa fa-align-left');

        yield IdField::new('id')->onlyOnIndex();

        yield TextField::new('title', 'Titre');

        yield TextField::new('slug')
            ->onlyOnIndex()
            ->setDisabled();

        yield TextEditorField::new('shortDescription', 'Résumé')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 2]]);

        yield TextEditorField::new('content', 'Contenu')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]]);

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

    public function translate(AdminContext $context): RedirectResponse
    {
        /** @var Post $post */
        $post = $context->getEntity()->getInstance();

        // Redirection vers une page de traduction personnalisée
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        $url = $adminUrlGenerator
            ->setController(self::class)
            ->setAction('translateForm')
            ->setEntityId($post->getId())
            ->generateUrl();

        return $this->redirect($url);
    }

    public function translateForm(AdminContext $context, Request $request): Response
    {
        /** @var Post $post */
        $post = $context->getEntity()->getInstance();

        if ($request->isMethod('POST')) {
            $locale = $request->request->get('locale');
            $translations = [
                'title' => $request->request->get('title'),
                'content' => $request->request->get('content'),
                'shortDescription' => $request->request->get('shortDescription'),
            ];

            $this->postTranslatableService->translatePost($post, $locale, $translations);
            $this->addFlash('success', sprintf('Article traduit en %s avec succès !', $locale));

            $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

            return $this->redirect($adminUrlGenerator->setController(self::class)->setAction('index')->generateUrl());
        }

        $availableLocales = $this->postTranslatableService->getAvailableLocales($post);
        $allTranslations = $this->postTranslatableService->getPostTranslations($post);

        return $this->render('admin/post/translate.html.twig', [
            'post' => $post,
            'availableLocales' => $availableLocales,
            'translations' => $allTranslations,
            'locales' => ['fr' => 'Français', 'en' => 'English'],
        ]);
    }
}
