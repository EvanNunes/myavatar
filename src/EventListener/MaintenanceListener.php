<?php

namespace App\EventListener;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

//#[AsEventListener(event: KernelEvents::REQUEST, priority: 1000)]
class MaintenanceListener
{
    public function __construct(
        #[Autowire('%en_maintenance%')] private bool $maintenance
    ) {}

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if ($request->getPathInfo() === "/maintenance") {
            if (!$this->maintenance) {
                $event->setResponse(new RedirectResponse($request->getBaseUrl()));
            }
            return;
        }

        if (!$this->maintenance) {
            return;
        }

        $baseUrl = $request->getBaseUrl();
        $maintenanceUrl = $baseUrl . '/maintenance';

        $event->setResponse(new RedirectResponse($maintenanceUrl));
    }
}
