<?php

namespace App\Controller;

use App\Entity\Interets;
use App\Form\ProfilType;
use App\Repository\InteretsRepository;
use App\Service\Interface\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use http\Client\Curl\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilController extends AbstractController
{

    private function renderProfil(string $sidebar, array $param = []): Response
    {
        $interets = $this->getUser()->getInterets();

        $param['sidebar'] = $sidebar;
        $param['interets'] = $interets;

        return $this->render('profil/index.html.twig', $param);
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
            $utilisateurManager->sauvegarderPhotoProfil($utilisateur, $fichierPhotoProfil);
            $entityManager->persist($utilisateur);
            $entityManager->flush();

        }

        return $this->renderProfil('propos', ['form' => $form, 'utilisateur' => $utilisateur]);

    }

    #[Route('/profil/link', name: 'link')]
    public function link(): Response
    {

        return $this->renderProfil('liens') ;

    }

    #[Route('/profil/link/add', name: 'add_link')]
    public function add_link(): Response
    {
        return $this->renderProfil('addliens') ;

    }

    #[Route('/profil/link/modify', name: 'modif_link')]
    public function modif_link(): Response
    {
        return $this->renderProfil('modifliens') ;

    }

    #[Route('/profil/verified-accounts', name: 'verified_accounts')]
    public function verifiedaccounts(): Response
    {

        return $this->renderProfil('compteverifier') ;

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
    public function delete_interests(Request $request, EntityManagerInterface $manager, InteretsRepository $interetsRepository, ?Interets $interet): Response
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
}
