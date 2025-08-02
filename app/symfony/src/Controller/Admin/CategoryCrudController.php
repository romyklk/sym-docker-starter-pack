<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use App\Service\Translation\CategoryTranslatableService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @extends AbstractCrudController<Category>
 */
class CategoryCrudController extends AbstractCrudController
{
    public function __construct(
        private CategoryTranslatableService $categoryTranslatableService,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Category::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Catégorie')
            ->setEntityLabelInPlural('Catégories')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $translateAction = Action::new('translate', 'Traduire', 'fa fa-language')
            ->linkToCrudAction('translate')
            ->displayIf(fn ($entity) => $entity instanceof Category);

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

        // === CONTENU ===
        yield FormField::addPanel('Contenu')->setIcon('fa fa-tag');

        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('name', 'Nom');
        yield TextField::new('slug')->onlyOnIndex()->setDisabled();

        // === MÉTADONNÉES ===
        yield FormField::addPanel('Métadonnées')->setIcon('fa fa-clock');

        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis à jour le')->hideOnForm();
    }

    public function translate(AdminContext $context): RedirectResponse
    {
        /** @var Category $category */
        $category = $context->getEntity()->getInstance();

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        $url = $adminUrlGenerator
            ->setController(self::class)
            ->setAction('translateForm')
            ->setEntityId($category->getId())
            ->generateUrl();

        return $this->redirect($url);
    }

    public function translateForm(AdminContext $context, Request $request): Response
    {
        /** @var Category $category */
        $category = $context->getEntity()->getInstance();

        if ($request->isMethod('POST')) {
            $locale = $request->request->get('locale');
            $translations = [
                'name' => $request->request->get('name'),
            ];

            $this->categoryTranslatableService->translateCategory($category, $locale, $translations);
            $this->addFlash('success', sprintf('Catégorie traduite en %s avec succès !', $locale));

            $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

            return $this->redirect($adminUrlGenerator->setController(self::class)->setAction('index')->generateUrl());
        }

        $availableLocales = $this->categoryTranslatableService->getAvailableLocales($category);
        $allTranslations = $this->categoryTranslatableService->getCategoryTranslations($category);

        return $this->render('admin/category/translate.html.twig', [
            'category' => $category,
            'availableLocales' => $availableLocales,
            'translations' => $allTranslations,
            'locales' => ['fr' => 'Français', 'en' => 'English'],
        ]);
    }
}
