<?php

namespace App\Controller\Admin;

use App\Entity\Contact;
use App\Entity\User;
use App\Entity\Waitlist;
use App\Message\SendEmailOperatorMessage;
use App\Repository\ContactRepository;
use App\Repository\EmailOperatorRepository;
use App\Repository\UserRepository;
use App\Repository\WaitlistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin_ze34xev/email-operator', name: 'app_email_operator')]
class AdminEmailOperatorController extends AbstractController
{
    public function __construct(
        private readonly ContactRepository $contactRepository,
        private readonly UserRepository $userRepository,
        private readonly WaitlistRepository $waitlistRepository,
        private readonly EmailOperatorRepository $emailOperatorRepository,
        private readonly MessageBusInterface $bus,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $params = $request->query->all('routeParams');
        $entityClass = strtolower($params['entityClass']);
        $id = $params['entity'];

        $lead = $this->resolveEntity($entityClass, $id);
        if (!$lead) {
            throw $this->createNotFoundException('Entité non trouvée ou invalide.');
        }

        $templates = $this->emailOperatorRepository->findAll();

        if ($request->isMethod('POST')) {
            $templateId = $request->request->get('template');
            $template = $this->emailOperatorRepository->find($templateId);

            if (!$template) {
                throw $this->createNotFoundException('Template non trouvée ou invalide.');
            }

            if ($lead instanceof Contact) {
                $message = new SendEmailOperatorMessage($template, null, $lead, null);
            } elseif ($lead instanceof User) {
                $message = new SendEmailOperatorMessage($template, null, null, $lead);
            } elseif ($lead instanceof Waitlist) {
                $message = new SendEmailOperatorMessage($template, $lead, null, null);
            } else {
                throw $this->createNotFoundException('Type d’entité non pris en charge.');
            }

            $this->bus->dispatch($message);
            $this->addFlash('success', 'Email en cours d’envoi.');

            return $this->redirect($request->getUri());
        }

        return $this->render('admin/email_operator.html.twig', [
            'lead' => $lead,
            'templates' => $templates,
        ]);
    }

    /**
     * Résout dynamiquement l'entité demandée.
     */
    private function resolveEntity(string $entityClass, int|string|null $id): Contact|User|Waitlist|null
    {
        if (!$id || !is_numeric($id)) {
            return null;
        }

        return match ($entityClass) {
            'contact' => $this->contactRepository->find($id),
            'user' => $this->userRepository->find($id),
            'waitlist' => $this->waitlistRepository->find($id),
            default => null,
        };
    }
}
