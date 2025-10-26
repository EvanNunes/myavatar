<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Service\FlashMessageHelperInterface;
use App\Service\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use function Symfony\Component\Translation\t;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class UtilisateurController extends AbstractController
{
    #[Route('/utilisateur', name: 'app_utilisateur')]
    public function index(): Response
    {
        return $this->render('utilisateur/index.html.twig', [
            'controller_name' => 'UtilisateurController',
        ]);
    }

    #[Route('/inscription', name: 'inscription', methods: ['GET', 'POST'])]
    public function inscription(Request $request, UtilisateurManagerInterface $utilisateurManager, EntityManagerInterface $entityManager, FlashMessageHelperInterface $flashMessageHelper): Response
    {
        if ($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('profil');
        }

        $utilisateur = new Utilisateur();
        $form = $this->createForm(UtilisateurType::class, $utilisateur, [
            'method' => 'POST',
            'action' => $this->generateUrl('inscription'),
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $utilisateurManager->processNewUtilisateur($utilisateur, $form->get('plainPassword')->getData(), $form->get('fichierPhotoProfil')->getData());
            $entityManager->persist($utilisateur);
            $entityManager->flush();
            $this->addFlash('success', "Inscription réussie !");
            return $this->redirectToRoute('connexion');
        }
        $flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->render("utilisateur/inscription.html.twig", ["success" => "success",
            "formulaireUtilisateur" => $form]);

    }


    #[Route('/connexion', name: 'connexion', methods: ['GET', 'POST'])]
    public function connexion(AuthenticationUtils $authenticationUtils) : Response {
        if($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('profil');
        }
        $lastUsername = $authenticationUtils->getLastUsername();
        return $this->render('utilisateur/connexion.html.twig',["lastUsername"=> $lastUsername]);
    }

    #[Route('/utilisateur/check-login', name: 'uti_check_login',options: ["expose" => true],methods: ['POST'])]
    public function checkLogin(UtilisateurManagerInterface $utilisateurManager, Request $request): JsonResponse
    {
        $login = $request->request->get('value');
        dump($request->getContent());
        $exists = $utilisateurManager->loginExists($login);
        return new JsonResponse(['exists' => $exists]);
    }

    #[Route('/utilisateur/check-email', name: 'uti_check_email', options: ["expose" => true],methods: ['POST'])]
    public function checkEmail(UtilisateurManagerInterface $utilisateurManager,Request $request): JsonResponse
    {
        $email = $request->request->get('value');
        $exists = $utilisateurManager->emailExists($email);
        return new JsonResponse(['exists' => $exists]);
    }

    #[Route('/utilisateur/supprimerCompte', name: 'supprimer_compte', methods: ['POST'])]
    public function suppressionCompte(EntityManagerInterface $entityManager, UtilisateurManagerInterface $utilisateurManager, TokenStorageInterface $tokenStorage, SessionInterface $session): Response
    {
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('error', 'Vous devez être connecté pour supprimer votre compte.');
            return $this->redirectToRoute('connexion');
        }
        $utilisateurManager->supprimerImage($user);
        $entityManager->remove($user);
        $entityManager->flush();
        $tokenStorage->setToken(null);
        $session->invalidate();
        $this->addFlash('success', 'Votre compte a été supprimé.');
        return $this->redirectToRoute('myavatar');
    }


}









