<?php

namespace App\Manager;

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
    private $urlGenerator;

    public function __construct(
        UrlGeneratorInterface $urlGenerator,
        EntityManagerInterface $entityManager,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        TranslatorInterface $translator
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
        $this->urlGenerator = $urlGenerator;
    }

    /**
     * Process the contact form submission
     */
    public function processContactForm(FormInterface $form, Request $request): ?RedirectResponse
    {
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            
            // Dispatch the contact message to the message bus
            $this->dispatchContactMessage($data);
            
            // Add a success flash message
            $this->addSuccessFlashMessage();
            
            // Redirect to the contact page
            return $this->createRedirectResponse();
        }
        
        return null;
    }
    
    /**
     * Dispatch the contact message to the message bus
     * 
     * @param array $data Form data
     */
    private function dispatchContactMessage(array $data): void
    {
        $this->messageBus->dispatch(new ContactMessage(
            $data['firstName'],
            $data['lastName'],
            $data['email'],
            $data['phone'] ?? null,
            $data['serviceType'],
            $data['message']
        ));
    }
    
    /**
     * Add a success flash message
     */
    private function addSuccessFlashMessage(): void
    {
        $this->flashMessageService->addSuccessMessage(
            $this->translator->trans('contact.message.success', [], 'messages')
        );
    }
    
    /**
     * Create a redirect response to the contact page
     */
    private function createRedirectResponse(): RedirectResponse
    {
        return new RedirectResponse(
            $this->urlGenerator->generate('app_contact')
        );
    }
}
