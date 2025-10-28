<?php

namespace App\Service\Interface;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\File\UploadedFile;

interface UtilisateurManagerInterface
{
    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement en base d'un nouvel utilisateur, après soumissions du formulaire (hachage du mot de passe, sauvegarde de la photo de profil...)
     */
    public function processNewUtilisateur(Utilisateur $utilisateur, ?string $plainPassword, ?UploadedFile $fichierPhotoProfil): void;

    public function processModifyMail(Utilisateur $utilisateur, string $newMail) : void;

    public function sauvegarderPhotoProfil(Utilisateur $utilisateur, ?UploadedFile $fichierPhotoProfil) : void;

    public function chiffrerMotDePasse(Utilisateur $utilisateur, ?string $plainPassword) : void;

    public function isSamePassword(Utilisateur $utilisateur, $passwordToCheck) : bool;
    
    public function loginExists(string $login): bool;

    public function emailExists(string $email): bool;

    public function supprimerImage(Utilisateur $utilisateur) : void;

    public function getAvatar(string $hash);
}