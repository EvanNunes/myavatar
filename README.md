# Projet MyAvatar
## Équipe
Projet réalisé par : Evan N, Damien R., Matteo T., Paulo MP.

---

## Manuel d'utilisation 

Un mini manuel d’utilisation : comment utiliser l’application, comment accéder à un avatar, gérer son profil, les différentes routes, comment utiliser la commande pour créer/supprimer des utilisateurs, etc.

Sur la page d'accueil du site, vous avez accès en haut à droite à l'inscription et à la connexion.
Pour l'inscription, vous devez renseigner tout les champs sauf la photo qui est optionnelle ensuite vous serez rediriger
sur la connexion. Entrez le mail et le mot de passe et vous serez rediriger sur votre profil.
Une fois connecté, vous avez la possibilité de vous déconnecter en haut à droite.
Sur la nav bar à gauche, l'utilisateur peut modifier ses informations (nom prenom, à propos, lieu et la photo),
ensuite dans l'onglet paramètres, vous pouvez changer l'email, le mot de passe, masquer votre profil et le supprimer

---


## Investissement de chaque membre 

Un récapitulatif de l’investissement de chaque membre du groupe dans le projet (globalement, qui a fait quoi).

- Damien
- Mattéo 
- Evan: 
  - Init du projet en utilisant les commandes symfony
  - Importation du frameWork Bootstrap 
  - Visuel du lien racine du projet 
  - Création de la navbar 
  - Profi :
    - Visuelle de la route /profil
    - Visuelle de la sideBar a gauche (APropos, Liens, CompteVérifier, Intérets, Paramètres, ...)
    - Controlleur : 
      - toutes les méthodes de redirections 
      - Méthode de Interets (Création Suppresion)
      - Méthode de CompteVérifer (Création, Modification, Suppresion)
  - Admin 
    - Visuelle de la route vers le Dashboard avec gestion pour ne pas supprimer un compte admin 
    - Controlleur : 
      - Sécurisation des actions avec is_granted
      - Méthode pour afficher le tableau des utilisateurs
      - Méthode pour supprimer un utilisation avec un check pour pas supprimer un admin 
  - Error
    - Template visuel pour l'erreur 404
    - Template visuel pour l'erreur 403
    - Template visuel pour l'erreur global 
  - Refonte visuelle de la page de Connexion 
  - Refonte visuelle de la page d'Inscription 
  - Refonte Visuelle de la page Maintenance
  - Visuelle des Messages Flash
  - Fixtures 
    - Création d'un fichier pour préremplire la table VerifiedSite
  - Entity 
    - Création de l'entity Interets
    - Création de l'entity VerifiedSite
    - Création de l'entity VerifiedAccount reliant les table Utilisateurs et VerifiedSite 


- Paulo 


---

## Installation de l'application 

Éventuellement, des indications supplémentaires s’il y a des choses particulières à faire pour lancer et tester votre application en local (autrement que de lancer le serveur, configurer et générer la base de données, etc…)

Commandes dans le docker :

composer install

Lier boostrap à l'environnement prod
php bin/console importmap:require bootstrap
php bin/console asset-map:compile

Si y a une erreur lié à l'erreur 500 faire
php bin/console c:c --env=dev
php bin/console c:c --env=prod

Si vous partez d'une BD vide faire :
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load

---

## Lien GitLab
Le lien du dépôt git où le code source de l’application est stocké.
