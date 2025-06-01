<?php

namespace App\Controller\Api;

use App\Message\DemoRequestMessage;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/demo-request', name: 'demo_request_')]
class DemoRequestController extends AbstractController
{
    #[Route('', name: 'submit', methods: ['POST'])]
    public function submitDemoRequest(
        Request $request,
        MessageBusInterface $messageBus,
        ValidatorInterface $validator,
        TranslatorInterface $translator
    ): Response {
        // Récupérer les données du formulaire
        $phone = $request->request->get('phone');
        $gdprConsent = $request->request->has('gdpr_consent');
        
        // Vérifier le consentement RGPD
        if (!$gdprConsent) {
            // Retourner une réponse JSON avec le statut d'erreur
            return $this->json([
                'status' => 'error',
                'message' => $translator->trans('demo_request.form.error.gdpr_consent')
            ]);
        }
        
        // Valider le numéro de téléphone
        $errors = $validator->validate($phone, [
            new Assert\NotBlank([
                'message' => $translator->trans('demo_request.form.error.empty_phone')
            ]),
            new Assert\Regex([
                'pattern' => '/^[0-9\s\-\+\.]{10,15}$/',
                'message' => $translator->trans('demo_request.form.error.invalid_phone')
            ])
        ]);
        
        if (count($errors) > 0) {
            // Retourner une réponse JSON avec le statut d'erreur
            return $this->json([
                'status' => 'error',
                'message' => $errors[0]->getMessage()
            ]);
        }
        
        try {
            // Créer et envoyer le message
            $message = new DemoRequestMessage(
                $phone,
                $request->getClientIp(),
                $request->headers->get('User-Agent'),
                $request->headers->get('Referer')
            );
            
            $messageBus->dispatch($message);
            
            // Stocker le statut de succès dans la session
            $request->getSession()->set('demo_request_status', [
                'status' => 'success',
                'message' => $translator->trans('demo_request.form.success')
            ]);
            
            // Retourner une réponse JSON avec le statut de succès
            return $this->json([
                'status' => 'success',
                'message' => $translator->trans('demo_request.form.success')
            ]);
        } catch (\Exception $e) {
            // Retourner une réponse JSON avec le statut d'erreur
            return $this->json([
                'status' => 'error',
                'message' => $translator->trans('demo_request.form.error.general')
            ]);
        }
    }
    
    #[Route('/reset', name: 'reset', methods: ['POST'])]
    public function resetDemoRequestStatus(Request $request): Response
    {
        // Supprimer le statut de la demande de démo de la session
        $request->getSession()->remove('demo_request_status');
        
        // Retourner une réponse JSON vide avec un statut 200
        return new Response('', Response::HTTP_OK);
    }
}
