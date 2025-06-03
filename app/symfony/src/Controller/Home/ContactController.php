<?php

namespace App\Controller\Home;

use App\Form\ContactType;
use App\Manager\ContactManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    public function __construct(
        private readonly ContactManager $contactManager,
    ) {
    }

    #[Route('/contact/{_locale}', name: 'app_contact', defaults: ['_locale' => 'fr'], requirements: ['_locale' => 'en|fr'])]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ContactType::class, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'contact_form',
        ]);

        // Utiliser le manager pour traiter le formulaire de contact
        $response = $this->contactManager->processContactForm($form, $request);
        if ($response) {
            return $response;
        }

        return $this->render('contact/contact.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
