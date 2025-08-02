<?php

declare(strict_types=1);

namespace App\EventListener;

use Gedmo\Translatable\TranslatableListener;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class LocaleListener implements EventSubscriberInterface
{
    public function __construct(
        private TranslatableListener $translatableListener,
        private string $defaultLocale = 'fr',
    ) {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // Récupère la locale depuis la requête ou utilise la locale par défaut
        $locale = $request->getLocale() ?: $this->defaultLocale;

        // Définit la locale pour les traductions Gedmo
        $this->translatableListener->setTranslatableLocale($locale);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 20],
        ];
    }
}
