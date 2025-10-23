<?php

namespace App\Controller;

use App\Service\UtilisateurManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class UtilisateurApiController extends AbstractController
{
    public function __construct(private UtilisateurManagerInterface $checker)
    {
    }

    #[Route('/api/utilisateur/check-login', name: 'api_check_login',options: ["expose" => true],methods: ['POST'])]
    public function checkLogin(Request $request): JsonResponse
    {
        $login = $request->request->get('value');
        dump($request->getContent());
        $exists = $this->checker->loginExists($login);
        return new JsonResponse(['exists' => $exists]);
    }

    #[Route('/api/utilisateur/check-email', name: 'api_check_email', options: ["expose" => true],methods: ['POST'])]
    public function checkEmail(Request $request): JsonResponse
    {
        $email = $request->request->get('value');
        $exists = $this->checker->emailExists($email);
        return new JsonResponse(['exists' => $exists]);
    }

}
