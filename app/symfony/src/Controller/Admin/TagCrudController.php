<?php

namespace App\Controller\Admin;

use App\Entity\Tag;
use App\Service\Translation\TagTranslatableService;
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
 * @extends AbstractCrudController<Tag>
 */
class TagCrudController extends AbstractCrudController
{
    public function __construct(
        private TagTranslatableService $tagTranslatableService,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Tag::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInPlural('Tags')
            ->setEntityLabelInSingular('Tag')
            ->setSearchFields(['id', 'name', 'slug'])
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $translateAction = Action::new('translate', 'Traduire', 'fa fa-language')
            ->linkToCrudAction('translate')
            ->displayIf(fn ($entity) => $entity instanceof Tag);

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
        yield TextField::new('name')->setLabel('Nom');
        yield TextField::new('slug')
            ->setLabel('Slug')
            ->onlyOnIndex()->setDisabled();

        // === MÉTADONNÉES ===
        yield FormField::addPanel('Métadonnées')->setIcon('fa fa-clock');

        yield DateTimeField::new('createdAt', 'Créé le')->onlyOnIndex();
        yield DateTimeField::new('updatedAt', 'Mis à jour le')->onlyOnIndex();
    }

    public function translate(AdminContext $context): RedirectResponse
    {
        /** @var Tag $tag */
        $tag = $context->getEntity()->getInstance();

        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        $url = $adminUrlGenerator
            ->setController(self::class)
            ->setAction('translateForm')
            ->setEntityId($tag->getId())
            ->generateUrl();

        return $this->redirect($url);
    }

    public function translateForm(AdminContext $context, Request $request): Response
    {
        /** @var Tag $tag */
        $tag = $context->getEntity()->getInstance();

        if ($request->isMethod('POST')) {
            $locale = $request->request->get('locale');
            $translations = [
                'name' => $request->request->get('name'),
            ];

            $this->tagTranslatableService->translateTag($tag, $locale, $translations);
            $this->addFlash('success', sprintf('Tag traduit en %s avec succès !', $locale));

            $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

            return $this->redirect($adminUrlGenerator->setController(self::class)->setAction('index')->generateUrl());
        }

        $availableLocales = $this->tagTranslatableService->getAvailableLocales($tag);
        $allTranslations = $this->tagTranslatableService->getTagTranslations($tag);

        return $this->render('admin/tag/translate.html.twig', [
            'tag' => $tag,
            'availableLocales' => $availableLocales,
            'translations' => $allTranslations,
            'locales' => ['fr' => 'Français', 'en' => 'English'],
        ]);
    }
}
