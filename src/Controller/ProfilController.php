<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'profil')]
    public function index(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'base',
        ]);
    }


    #[Route('/profil/about', name: 'about')]
    public function about(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'propos',
        ]);
    }

    #[Route('/profil/link', name: 'link')]
    public function link(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'liens',
        ]);
    }

    #[Route('/profil/link/add', name: 'add_link')]
    public function add_link(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'addliens',
        ]);
    }

    #[Route('/profil/link/modify', name: 'modif_link')]
    public function modif_link(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'modifliens',
        ]);
    }

    #[Route('/profil/verified-accounts', name: 'verified_accounts')]
    public function verifiedaccounts(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'compteverifier',
        ]);
    }
    #[Route('/profil/interests', name: 'interests')]
    public function interests(): Response
    {
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'interets',
        ]);
    }
}
