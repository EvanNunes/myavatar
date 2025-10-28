<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\ProfilType;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use App\Service\Interface\FlashMessageHelperInterface;
use App\Service\Interface\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

use function Symfony\Component\Translation\t;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class UtilisateurController extends AbstractController
{
    public function __construct(private KernelInterface $appKernel){}
    #[Route('/utilisateur', name: 'app_utilisateur')]
    public function index(): Response
    {
        return $this->render('utilisateur/index.html.twig', [
            'controller_name' => 'UtilisateurController',
        ]);
    }

    #[Route('/inscription', name: 'inscription', methods: ['GET', 'POST'])]
    public function inscription(
        Request $request,
        UtilisateurManagerInterface $utilisateurManager,
        EntityManagerInterface $entityManager,
        FlashMessageHelperInterface $flashMessageHelper
    ): Response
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
            $utilisateurManager->processNewUtilisateur(
                $utilisateur,
                $form->get('plainPassword')->getData(),
                $form->get('fichierPhotoProfil')->getData()
            );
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

    #[Route('/avatar/{hash}', name: 'get_avatar', methods: ['GET', 'POST'])]
    public function getAvatar(UtilisateurManagerInterface $utilisateurManager, string $hash, UtilisateurRepository $utilisateurRepository) : Response {
        $file = $this->appKernel->getProjectDir();

        $mailHashConnectee = '';

        if ($this->isGranted('ROLE_USER')) {
            $utilisateur = $this->getUser();
            $mailHashConnectee = $utilisateur->getMailHash();
        }
        $photoProfil = $utilisateurManager->getAvatar($hash);
        $user = $utilisateurRepository->findOneBy(['mailHash' => $hash]);
        if ($photoProfil && $user != null && !$user->isMasquer()){
            $file = $file . "/var/utilisateurs_avatar/uploads/" . $photoProfil;
        }else if($utilisateurManager->getAvatar($hash) == null && $mailHashConnectee === $hash && $utilisateur->getPhotoProfil() != null  ){
            $file = $file . "/var/utilisateurs_avatar/uploads/" . $utilisateur->getPhotoProfil();
        }else{
            $file = "img/anonyme.png";
        }
        if (!file_exists($file)) {
            $file = "img/anonyme.png";
        }

        $response = new BinaryFileResponse($file);
        return $response;
    }

    #[Route('/utilisateur/check-login', name: 'uti_check_login',options: ["expose" => true],methods: ['POST'])]
    public function checkLogin(UtilisateurManagerInterface $utilisateurManager, Request $request): JsonResponse
    {
        $login = $request->request->get('value');
        $exists = $utilisateurManager->loginExists($login);
        return new JsonResponse(['exists' => $exists]);
    }

    #[Route('/utilisateur/check-email', name: 'uti_check_email', options: ["expose" => true],methods: ['POST'])]
    public function checkEmail(UtilisateurManagerInterface $utilisateurManager,Request $request): JsonResponse{
        $email = $request->request->get('value');
        $exists = $utilisateurManager->emailExists($email);
        return new JsonResponse(['exists' => $exists]);
    }

    #[Route('/utilisateur/toggle-masque', name: 'uti_toggle_masque', options: ["expose" => true], methods: ['POST'])]
    public function toggleMasque(EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['error' => 'Utilisateur non connecté'], 403);
        }

        $nouvelEtat = !$user->isMasquer();
        $user->setMasquer($nouvelEtat);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'masquer' => $nouvelEtat
        ]);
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