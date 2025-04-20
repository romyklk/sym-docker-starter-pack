<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class LocaleSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private string $defaultLocale = 'fr',
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => [['onKernelRequest', 20]],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if (!$event->isMainRequest()) {
            return;
        }
        if ($request->hasSession() && $locale = $request->getSession()->get('_locale')) {
            $request->setLocale($locale);

            return;
        }

        if ($request->attributes->has('_locale')) {
            $locale = $request->attributes->get('_locale');

            if ($request->hasSession()) {
                $request->getSession()->set('_locale', $locale);
            }

            $request->setLocale($locale);

            return;
        }

        if ($request->cookies->has('_locale')) {
            $locale = $request->cookies->get('_locale');
            $request->setLocale($locale);

            if ($request->hasSession()) {
                $request->getSession()->set('_locale', $locale);
            }

            return;
        }

        $request->setLocale($this->defaultLocale);
    }
}
