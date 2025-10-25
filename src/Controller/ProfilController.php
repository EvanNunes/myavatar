<?php

namespace App\Controller;

use App\Entity\Interets;
use App\Repository\InteretsRepository;
use Doctrine\ORM\EntityManagerInterface;
use http\Client\Curl\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'profil')]
    public function index(): Response
    {

        $interets = $this->getUser()->getInterets();
        return $this->render('profil/index.html.twig', [
            'sidebar' => 'base',
            'interets' => $interets,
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


        return $this->render('profil/index.html.twig', [
            'sidebar' => 'interets',
            'interets' => $interets
        ]);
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


        return $this->render('profil/index.html.twig', [
            'sidebar' => 'interets',
            'interets' => $interets
        ]);
    }
}
