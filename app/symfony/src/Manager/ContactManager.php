<?php

namespace App\Manager;

use App\Entity\Contact;
use App\Message\ContactMessage;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ContactManager extends BaseManager
{
    public function __construct(
        private readonly UrlGeneratorInterface $urlGenerator,
        EntityManagerInterface $entityManager,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        TranslatorInterface $translator,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * Process the contact form submission.
     */
    public function processContactForm(FormInterface $form, Request $request): ?RedirectResponse
    {
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $contact = $form->getData();
                // Set the privacy acceptance
                $this->entityManager->persist($contact);
                $this->entityManager->flush();
                // Dispatch the contact message to the message bus
                $this->dispatchContactMessage($contact);
                $this->flashMessageService->addFlashMessage('success', 'contact.form.success');

                return $this->createRedirectResponse($request, true);
            } catch (\Exception $e) {
                return $this->createRedirectResponse($request, false);
            }
        }

        return null;
    }

    /**
     * Dispatch the contact message to the message bus.
     */
    private function dispatchContactMessage(Contact $contact): void
    {
        $this->messageBus->dispatch(new ContactMessage(
            $contact->getFirstName() ?? '',
            $contact->getLastName() ?? '',
            $contact->getEmail() ?? '',
            $contact->getNumber() ?? '',
            $contact->getServiceType() ?? '',
            $contact->getMessage() ?? '',
        ));
    }

    /**
     * Create a redirect response to the contact page.
     */
    private function createRedirectResponse(Request $request, bool $success = false): RedirectResponse
    {
        $params = ['_locale' => $request->getLocale()];
        if ($success) {
            $params['success'] = '1';
        }

        return new RedirectResponse(
            $this->urlGenerator->generate('app_contact', $params)
        );
    }
}
