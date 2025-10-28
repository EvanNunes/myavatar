<?php

namespace App\Controller;

use App\Entity\Interets;
use App\Entity\VerifiedAccount;
use App\Entity\VerifiedSite;
use App\Form\MailType;
use App\Form\PasswordType;
use App\Form\ProfilType;
use App\Repository\InteretsRepository;
use App\Repository\UtilisateurRepository;
use App\Repository\VerifiedAccountRepository;
use App\Repository\VerifiedSiteRepository;
use App\Service\Interface\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use http\Client\Curl\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ProfilController extends AbstractController
{



    private function renderProfil(string $sidebar, array $ext = []): Response
    {
        $interets = $this->getUser()->getInterets();
        $account = $this->getUser()->getVerifiedAccounts();
        $liens = $this->getUser()->getLiens() ;

        return $this->render('profil/index.html.twig', array_merge([
            'sidebar' => $sidebar,
            'liens' => $liens,
            'interets' => $interets,
            'verified_accounts' => $account,
        ],$ext
        ));
    }



    #[Route('/profil', name: 'profil')]
    public function index(): Response
    {
        return $this->renderProfil('base') ;
    }


    #[Route('/profil/about', name: 'about')]
    public function about(
        Request $request,
        EntityManagerInterface $entityManager,
        UtilisateurManagerInterface $utilisateurManager
    ): Response
    {
        if (!$this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('connexion');
        }
        $utilisateur = $this->getUser();
        $form = $this->createForm(ProfilType::class, $utilisateur, [
            'method' => 'POST',
            'action' => $this->generateUrl('about'),
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $fichierPhotoProfil = $form["photoProfil"]->getData();
            $vouloirSupprimer = $form["supprimerImage"]->getData();

            if ($vouloirSupprimer){
                $utilisateurManager->supprimerImage($utilisateur);
            }
            $utilisateurManager->sauvegarderPhotoProfil($utilisateur, $fichierPhotoProfil);
            $entityManager->persist($utilisateur);
            $entityManager->flush();
            $this->addFlash('success', 'Profil mit à jour, réactualisez la page pour voir la modification');
            return $this->redirectToRoute('profil');

        }

        return $this->renderProfil('propos', ['form' => $form, 'utilisateur' => $utilisateur]);

    }

    #[Route('/profil/link', name: 'link')]
    public function link(): Response
    {

        return $this->renderProfil('liens') ;

    }

    #[Route('/profil/link/add', name: 'add_link', methods: ['GET', 'POST'])]
    public function add_link(Request $request, EntityManagerInterface $manager): Response
    {
        if ($request->isMethod('POST')) {
            $usr = $this->getUser();
            $nom = $request->request->get('titre');
            $url = $request->request->get('url');
            $wasAdded = $usr->addLien($nom, $url);

            if(!$wasAdded) {
                $this->addFlash('error', 'Ce nom est déjà utilisé.');
            } else {
                $manager->persist($usr);
                $manager->flush();
                $this->addFlash('success', 'Lien ajouté avec succès !');
            }

            return $this->redirectToRoute('link');
        }

        return $this->renderProfil('addLiens');
    }

    #[Route('/profil/link/{ancienNom}/modify', name: 'modif_link', methods: ['GET', 'POST'])]
    public function modif_link(Request $request, EntityManagerInterface $manager, string $ancienNom): Response
    {
        if ($request->isMethod('POST')) {
            $usr = $this->getUser();
            $nom = $request->request->get('titre');
            $url = $request->request->get('url');
            $wasChanged = $usr->setLien($ancienNom, $nom, $url);

            if(!$wasChanged) {
                $this->addFlash('error', 'Ce nom est déjà utilisé.');
            } else {
                $manager->persist($usr);
                $manager->flush();
                $this->addFlash('success', 'Lien modifié avec succès !');
            }

            return $this->redirectToRoute('link');
        }

        $ancienneUrl = $request->query->get('ancienneUrl');
        return $this->renderProfil('modifLiens', ['ancienNom' => $ancienNom, 'ancienneUrl' => $ancienneUrl]);
    }

    #[Route('/profil/link/{nom}/delete', name: 'delete_link', options: ["expose" => true], methods: ['DELETE'])]
    public function delete_link(EntityManagerInterface $manager, string $nom): Response
    {
        $usr = $this->getUser();
        $wasDeleted = $usr->removeLien($nom);

        if($wasDeleted) {
            $manager->persist($usr);
            $manager->flush();
            $this->addFlash('success', 'Lien supprimé avec succès !');
        } else {
            $this->addFlash('error', 'Lien introuvable.');
        }

        return $this->redirectToRoute('link');
    }

    #[Route('/profil/verified-accounts', name: 'verified_accounts')]
    public function verifiedAccounts(): Response
    {

        return $this->renderProfil('compteVerifier') ;

    }
    #[Route('/profil/verified-accounts/{nom}/add', name: 'add_verified_accounts', methods: ['GET', 'POST'])]
    public function addVerifiedAccount(
        ?VerifiedSite $verifiedSite,
        Request $request,
        EntityManagerInterface $manager,
        VerifiedAccountRepository $accountRepository
    ): Response
    {
        $user = $this->getUser();
        $existing = $accountRepository->getAccountParUserEtSite($user, $verifiedSite);


        if ($request->isMethod('POST')) {
            $urlFin = trim($request->request->get('urlfin'));

            if (!$urlFin) {
                $this->addFlash('error', 'Le champ ne peut pas être vide.');
                return $this->redirectToRoute('add_verified_accounts', ['nom' => $verifiedSite->getNom()]);
            }

            if ($existing) {
                $existing->setSuffixe($urlFin);
                $this->addFlash('success', 'Ton lien a été mis à jour !');
            } else {
                $verifiedAccount = new VerifiedAccount();
                $verifiedAccount->setUser($user);
                $verifiedAccount->setSite($verifiedSite);
                $verifiedAccount->setSuffixe($urlFin);

                $manager->persist($verifiedAccount);
                $this->addFlash('success', 'Compte ajouté avec succès !');
            }

            $manager->flush();
            return $this->redirectToRoute('verified_accounts');

        }

        return $this->renderProfil('addCompteVerifier', ['site' => $verifiedSite, 'account' => $existing]) ;

    }


    #[Route('/profil/verified-accounts/{nom}/remove', name: 'remove_verified_accounts')]
    public function removeVerifiedAccount(
        ?VerifiedSite $verifiedSite,
        Request $request,
        EntityManagerInterface $manager,
        VerifiedAccountRepository $accountRepository
    ): Response
    {

        $user = $this->getUser();
        $account = $accountRepository->getAccountParUserEtSite($user, $verifiedSite);

        if ($account != null) {
            $user->removeVerifiedAccount($account);
            $manager->persist($user);
            $manager->flush();
            $this->addFlash('success', 'Le compte vérifié ' . $account->getSite()->getNom() . " a bien été supprimé ");
        }
        else {
            $this->addFlash('error', "Le compte n'a pas pu être retiré ");
        }

        return $this->renderProfil('compteVerifier') ;


    }


    #[Route('/profil/interests', name: 'interests', methods: ['GET', 'POST'])]
    public function interests(Request $request, EntityManagerInterface $manager, InteretsRepository $interetsRepository): Response
    {


        if ($request->isMethod('POST')) {
            $interetnom = $request->request->get('interets'); // ex: "musique, sport, jeux vidéo"
            $user = $this->getUser();

            if ($interetnom != null ) {

                // On cherche s’il existe déjà
                $interet = $interetsRepository->getInteretParNom($interetnom);

                // Sinon, on le crée
                if (!$interet) {
                    $interet = new Interets();
                    $interet->setNom($interetnom);
                    $manager->persist($interet);
                }

                // Et on l’associe à l’utilisateur (si pas déjà lié)
                $user->addInteret($interet);


            $manager->persist($user);
            $manager->flush();

            $this->addFlash('success', 'Tes intérêts ont été mis à jour !');
            }
            else {
                $this->addFlash('error', 'Une erreur est survenue !');
            }
            return $this->redirectToRoute('interests');

        }


        $interets = $this->getUser()->getInterets();


        return $this->renderProfil('interets') ;
    }

    #[Route('/profil/interests/delete/{nom}', name: 'delete_interests')]
    public function remove_interests(Request $request, EntityManagerInterface $manager, InteretsRepository $interetsRepository, ?Interets $interet): Response
    {
        $user = $this->getUser();
        $interets = $user->getInterets();

        if ($interets->contains($interet)) {
            $interets->removeElement($interet);
            $manager->persist($user);
            $manager->flush();
            $this->addFlash('success', 'Tes intérêts ont été mis à jour !');

        }
        else {
            $this->addFlash('error', 'Une erreur est survenue !');


        }


        return $this->renderProfil('interets') ;

    }

    #[Route('/profil/settings', name: 'settings')]
    public function settings(): Response
    {
        return $this->renderProfil('settings') ;
    }

    #[Route('/profil/settings/mail', name: 'modifmail')]
    public function modifMail(
        Request $request,
        UtilisateurManagerInterface $utilisateurManager,
        EntityManagerInterface $manager,
        UtilisateurRepository $utilisateurRepository
    ): Response{

        $utilisateur = $this->getUser();

        $form = $this->createForm(MailType::class, $utilisateur, [
            'method' => 'POST',
            'action' => $this->generateUrl('modifmail'),
        ]);

        $mail = $utilisateur->getAdresseEmail();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $newMail = $form->get('newAdresseEmail')->getData();
            if($newMail ==  $mail || $utilisateurRepository->findOneBy(['adresseEmail' => $mail]) == null) {
                $utilisateur->setAdresseEmail($mail);
            }else{
                $utilisateurManager->processModifyMail($utilisateur, $newMail);
            }
            $manager->persist($utilisateur);
            $manager->flush();
            $this->addFlash('success', 'Mail modifié avec succès ');
            return $this->redirectToRoute('profil');

        }
        return $this->renderProfil('modifMail', ['form' => $form]) ;
    }

    #[Route('/profil/settings/password', name: 'modifpassword')]
    public function modifPassword(
        Request $request,
        UtilisateurManagerInterface $utilisateurManager,
        EntityManagerInterface $manager
    ): Response
    {
        $utilisateur = $this->getUser();
        $form = $this->createForm(PasswordType::class, $utilisateur, [
            'method' => 'POST',
            'action' => $this->generateUrl('modifpassword'),
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('password')->getData();
            $newPlainPassword = $form->get('newPassword')->getData();
            if($newPlainPassword != $plainPassword && $utilisateurManager->isSamePassword($utilisateur, $plainPassword)) {
                $utilisateurManager->chiffrerMotDePasse($utilisateur, $newPlainPassword);
            }
            $manager->persist($utilisateur);
            $manager->flush();
            $this->addFlash('success', 'Mot de passe modifié avec succès ');
            return $this->redirectToRoute('profil');
        }
        return $this->renderProfil('modifPassword',['form' => $form]) ;
    }
}
