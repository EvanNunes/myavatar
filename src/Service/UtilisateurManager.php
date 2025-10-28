<?php
namespace App\Service;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Service\Interface\UtilisateurManagerInterface;
use Symfony\Component\Filesystem\Filesystem;

class UtilisateurManager implements UtilisateurManagerInterface
{

    public function __construct(
        #[Autowire('%dossier_photo_profil%')] private string $dossierPhotoProfil,
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $entityManager,
        private Filesystem $fileSystem

        //Injection du paramètre dossier_photo_profil
        //Injection du service UserPasswordHasherInterface
    ){}

    /**
     * Chiffre le mot de passe puis l'affecte au champ correspondant dans la classe de l'utilisateur
     */
    public function chiffrerMotDePasse(Utilisateur $utilisateur, ?string $plainPassword) : void {
        $hashed = $this->passwordHasher->hashPassword($utilisateur, $plainPassword);
        $utilisateur->setPassword($hashed);
    }

    public function isSamePassword(Utilisateur $utilisateur, $passwordToCheck) : bool {
        if($this->passwordHasher->isPasswordValid($utilisateur, $passwordToCheck)){
            return true;
        }
        return false;
    }

    /**
     * Sauvegarde l'image de profil dans le dossier de destination puis affecte son nom au champ correspondant dans la classe de l'utilisateur
     */
    public function sauvegarderPhotoProfil(Utilisateur $utilisateur, ?UploadedFile $fichierPhotoProfil) : void {
        if($fichierPhotoProfil != null) {
            $fileName = $utilisateur->getMailHash() . '.' . $fichierPhotoProfil->guessExtension();
            $fichierPhotoProfil->move($this->dossierPhotoProfil, $fileName);
            $utilisateur->setPhotoProfil($fileName);
            //On configure le nom de l'image à sauvegarder
            //On la déplace vers son dossier de destination
            //On met à jour l'attribut "nomPhotoProfil" de l'utilisateur
        }
    }

    private function renameProfilPicture(string $path, string $newPath) : void {
        $this->fileSystem->rename($path, $newPath);
    }

    private function chiffrerMail(Utilisateur $utilisateur) : void{
        $email = strtolower(trim($utilisateur->getAdresseEmail()));
        $mailHash = hash('sha256', $email);
        $utilisateur->setMailHash($mailHash);
    }
    public function supprimerImage(Utilisateur $utilisateur) : void
    {
        $filename = $utilisateur->getPhotoProfil();
        if ($filename) {
            $filePath = $this->dossierPhotoProfil . '/' . $filename;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $utilisateur->setPhotoProfil(null);
    }

    private function initialiserMasquer(Utilisateur $utilisateur) : void{
        $utilisateur->setMasquer(true);
    }

    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement en base d'un nouvel utilisateur, après soumissions du formulaire (hachage du mot de passe, sauvegarde de la photo de profil...)
     */
    public function processNewUtilisateur(Utilisateur $utilisateur, ?string $plainPassword, ?UploadedFile $fichierPhotoProfil) : void {
        $this->chiffrerMotDePasse($utilisateur, $plainPassword);
        $this->chiffrerMail($utilisateur);
        $this->sauvegarderPhotoProfil($utilisateur, $fichierPhotoProfil);
        $this->initialiserMasquer($utilisateur);
    }

    public function processModifyMail(Utilisateur $utilisateur, string $newMail) : void {
        $utilisateur->setAdresseEmail($newMail);
        $this->chiffrerMail($utilisateur);

        if ($utilisateur->getPhotoProfil() != null ){
            $path = $this->dossierPhotoProfil . '/' . $utilisateur->getPhotoProfil();
            $newPath = $this->dossierPhotoProfil . '/' . $utilisateur->getMailHash();
            $extension = "." . pathinfo($utilisateur->getPhotoProfil(), PATHINFO_EXTENSION);
            $utilisateur->setPhotoProfil($utilisateur->getMailHash() . $extension);
            $this->renameProfilPicture($path, $newPath . $extension);
        }
    }


    public function loginExists(string $login): bool
    {
        return (bool) $this->entityManager->getRepository(Utilisateur::class)->findOneBy(['login' => $login]);
    }

    public function emailExists(string $email): bool
    {
        return (bool) $this->entityManager->getRepository(Utilisateur::class)->findOneBy(['adresseEmail' => $email]);
    }

    public function getAvatar(string $hash){
        $utilisateur = $this->entityManager->getRepository(Utilisateur::class)->findOneBy(['mailHash' => $hash]);
        if(!$utilisateur){
            return null;
        }
        else if ($utilisateur->isMasquer()){
            return null;
        }else{
            return $utilisateur->getPhotoProfil();
        }
    }

}