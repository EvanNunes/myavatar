# Projet MyAvatar
## Équipe
Projet réalisé par : Evan N, Damien R., Matteo T., Paulo MP.

---

## Manuel d'utilisation 

Un mini manuel d’utilisation : comment utiliser l’application, comment accéder à un avatar, gérer son profil, les différentes routes, comment utiliser la commande pour créer/supprimer des utilisateurs, etc.

Sur la page d'accueil du site, vous avez accès en haut à droite à **l'inscription** et à la **connexion.**

Pour l'inscription, vous devez renseigner tous les champs sauf la photo qui est optionnelle ensuite vous serez redirigé
sur la connexion.

Entrez le mail et le mot de passe et vous serez redirigé sur votre profil.

Une fois connecté, vous aurez la possibilité de vous déconnecter en haut à droite.

Sur la nav-bar à gauche, l'utilisateur peut :

- A propos : modifier ses informations (nom prenom, à propos, lieu et la photo)
- Liens : Ajouter des liens comme le PortFolio
- Compte Vérifiers : Ajouter des Compte Vérifiers comme LinkedIn, YouTube ... 
- Intérêts : Ce qu'on aime dans la vie
- Paramètres : 
  - Modification de l'adresse mail 
  - Modification du Mot de Passe
  - masquer le profil
  - Supprimer le profil
- Interface Admin permettant de visualiser les comptes et de supprimer des comtpes 

### Fonctionnement des commandes:

```shell
php bin/console remove:user [login]
```
 Permet de supprimer un utilisateur (et sa photo de profil) à partir de son login, il n'y a pas d'option pour cette commande.


```shell
php bin/console add:user
```
Ajoute un utilisateur avec son login, mot de passe, adresse mail, et rôle.

Il est possible d'exécuter la commande avec certains paramètres manquants, voir tous, car elle vérifie pour chacun s'il est vide, et si oui, demande à l'utilisateur d'entrer / choisir une valeur. Pour les paramètres uniques comme le login et le mail, la commande vérifie qu'il n'existe pas déjà dans la bd. Il n'y a pas d'option pour cette commande.


### Utilisateurs : 

- Evian 
  - mail : evian@gmaiL.com
  - mdp : Sae@A3S5
  - **ADMIN**
- PAULO
  - mail : paulo@gmail.com
  - mdp : Sae@A3S5



---
## Maintenance

Pour passer le site en mode maintenance, il faut donner la valeur true au paramètre en_maintenance dans le fichier services.yaml.

---


## Investissement de chaque membre 

- ### Damien **23%**
  - Profil : 
    - Modif de Mail 
    - Modif de Mot De Passe
    - Gestion de A Propos 
      - Modifier Photo
      - Modifier Login 
      - Modifier Lieu 
      - Modifier Description
      - Supprimer la photo 
    - affichage de la page profil avec link de la photo de profil
  - Photo de Profil 
    - Hash 256 du mail pour la photo de profi 
    - stockage des photos de profils dans var/utilsiateur_avatar
    - Création d'une route pour récupérer la photo de profil


- ### Mattéo **27%**
  - Ajax 
    - Vérification du mail à l'inscription et à la modification
    - Vérification du login à l'inscription et la ma modification 
  - Connexion 
  - Inscription 
  - Déconnexion
  - Supprimer un Utilisateur 
  - Masquer la photo de profil 
  - Maintenance 50%
  - Messages Flash 
  - Uploads des images


- ### Evan: **27%**
  - Init du projet en utilisant les commandes symfony
  - Visuelle du site
  - Importation du frameWork Bootstrap 
  - Visuel du lien racine du projet 
  - Création de la navbar 
  - Profil :
    - Controlleur : 
      - toutes les méthodes de redirections 
      - Méthode de Interets (Création Suppresion)
      - Méthode de CompteVérifer (Création, Modification, Suppresion)
  - Admin 
    - Controlleur : 
      - Sécurisation des actions avec is_granted
      - Méthode pour afficher le tableau des utilisateurs
      - Méthode pour supprimer un utilisation avec un check pour pas supprimer un admin 
  - Error
    - Template l'erreur 404
    - Template l'erreur 403
    - Template l'erreur global
  - Visuelle des Messages Flash
  - Fixtures 
    - Création d'un fichier pour préremplire la table VerifiedSite


- ### Paulo **23%**
  -  Commandes
     - Commande add:user Création d'un Utilisateur 
     - Commande remove:user Supprimer un Utilisateur 
  -  Mode Maintenance (50%)
  -  Contenu de la page d'accueil
  -  Gestion de l'attribut "liens"
     - Avec création de lien
     - Modification de lien 
     - Suppressions de lien 
     - Affichage des liens sur le profil
     - Ajout de la colonne lien dans la BD 




---

## Installation de l'application 

Éventuellement, des indications supplémentaires s’il y a des choses particulières à faire pour lancer et tester votre application en local (autrement que de lancer le serveur, configurer et générer la base de données, etc…)

Commandes dans le docker :

```shell
composer install
```

Lier boostrap à l'environnement prod
```shell
php bin/console importmap:require bootstrap
php bin/console asset-map:compile
```

Si y a une erreur lié à l'erreur 500 faire
```shell
php bin/console c:c --env=dev
php bin/console c:c --env=prod
```


Si vous partez d'une BD vide faire :
```shell
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```
---

## Liens 
Le lien du dépôt git : https://gitlabinfo.iutmontp.univ-montp2.fr/nunesevan/myavatar/-/tree/feature/readme?ref_type=heads


Lien Webinfo :  https://webinfo.iutmontp.univ-montp2.fr/~nunesev/myavatar/public