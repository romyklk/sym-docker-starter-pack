<?php

namespace App\Controller\Home;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Manager\ContactManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    public function __construct(
        private readonly ContactManager $contactManager,
    ) {
    }

    #[Route('/contact/{_locale}', name: 'app_contact', defaults: ['_locale' => 'fr'], requirements: ['_locale' => 'en|fr'])]
    public function contact(
        Request $request,
        #[MapQueryParameter] ?string $success = null,
    ): Response {
        $showSuccess = '1' === $success;

        if ($showSuccess) {
            return $this->render('contact/contact.html.twig', [
                'form' => null,
                'showSuccess' => true,
            ]);
        }

        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'contact_form',
        ]);

        $response = $this->contactManager->processContactForm($form, $request);
        if ($response) {
            return $response;
        }

        return $this->render('contact/contact.html.twig', [
            'form' => $form->createView(),
            'showSuccess' => false,
        ]);
    }
}
