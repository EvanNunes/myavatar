<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin')]
    public function admin(UtilisateurRepository $utilisateurRepository): Response
    {
        $users = $utilisateurRepository->findAll();
        return $this->render('admin/index.html.twig', [
            'users' => $users,
        ]);
    }



    #[Route('/user/delete/{id}', name: 'admin_user_delete', methods: ['POST', 'GET'])]
    public function delete(?Utilisateur $utilisateur, EntityManagerInterface $manager): Response
    {
        if (in_array('ROLE_ADMIN', $utilisateur->getRoles())) {
            $this->addFlash('error', "Impossible de supprimer un administrateur.");
            return $this->redirectToRoute('admin');
        }
        $manager->remove($utilisateur);
        $manager->flush();
        $this->addFlash('success', "L'utilisateur a bien été supprimé.");
        return $this->redirectToRoute('admin');
    }


}
