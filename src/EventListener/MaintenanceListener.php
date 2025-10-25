<?php

namespace App\EventListener;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

#[AsEventListener(event: KernelEvents::REQUEST, priority: 1000)]
class MaintenanceListener
{
    public function __construct(
        #[Autowire(env: 'APP_ENV')] private string $appEnv
    ) {}

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if($request->getPathInfo() === "/maintenance" && $this->appEnv === 'dev') {
            return;
        }else if ($request->getPathInfo() === "/maintenance" && $this->appEnv === 'prod'){
            $event->setResponse(new RedirectResponse($request->getBaseUrl()));
            return;
        }

        if ($this->appEnv === 'prod') {
            return;
        }


        $baseUrl = $request->getBaseUrl();
        $maintenanceUrl = $baseUrl . '/maintenance';

        $event->setResponse(new RedirectResponse($maintenanceUrl));
    }
}
