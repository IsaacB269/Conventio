# **Conventio – Rappel des user stories**

> **Conventio : processus digitalisé d'établissement de conventions de stage**

> Rappel des user stories vues jusqu'alors. Assurez-vous de les avoir dans votre projets Github conventio associé à votre dépôt.

---

## **US 1 – Inscription**

**En tant qu'** utilisateur **, je souhaite** pouvoir m'inscrire dans l'application **afin de** accéder aux fonctionnalités.

### **Détails**

Formulaire d'inscription avec :

* champ **Email** (exemple en filigrane : `email@lycee-faure.fr` si Étudiant, `email@ac-grenoble.fr` si Professeur)  
* champ **Nom**  
* champ **Prénom**  
* champ **Mot de passe**  
* champ **Confirmation du mot de passe**  
* bouton **« Valider »**

**Exigences :**

* Tous les champs du formulaire doivent utiliser des **floating labels**.  
* Si l'email n'est pas au bon format : ne pas créer le compte et afficher une **alerte en haut de page** redonnant la règle de format des emails :  
  * Étudiant : l'email doit être au format `@lycee-faure.fr`  
  * Professeur : l'email doit être au format `@ac-grenoble.fr`  
* Les formats d'adresse étudiants et profs doivent être **paramétrables par un administrateur** (page de paramétrage accessible uniquement au rôle admin).  
* Le contrôle du format d'email doit se faire **côté front et côté back**.

**À l'issue de l'inscription :**

* L'utilisateur reçoit un **email de validation** de son compte.  
* Redirection automatique vers la **page d'authentification**, avec un message d'alerte de type **« Succès »** informant que le compte a été créé et qu'il faut vérifier ses emails pour le valider.

---

## **US 2 – Authentification**

**En tant qu'** utilisateur **, je souhaite** pouvoir m'authentifier avec un email et un mot de passe **afin de** accéder aux fonctionnalités restreintes de l'application.

### **Détails**

Formulaire d'authentification avec :

* champ **email**  
* champ **mot de passe** (caché, avec petit œil en icône pour l'afficher)  
* bouton **« Valider »**

**Règles :**

* En cas d'échec d'authentification, afficher : *« Erreur d'authentification. Veuillez réessayer »*.  
* Si, après un succès d'authentification, le **profil n'est pas complet** (numéro de téléphone portable manquant et/ou niveau non sélectionné pour l'étudiant ; niveau non sélectionné pour le professeur), **rediriger automatiquement vers la page Profil** afin que l'utilisateur complète son profil.  
* Après **5 échecs d'authentification successifs** : interdire l'authentification pendant **5 minutes**, avec un message indiquant ce blocage.  
* Si l'utilisateur **n'a pas validé son compte**, il ne doit pas pouvoir s'authentifier. Message : *« Vous devez valider votre compte avant de pouvoir vous authentifier. Vérifiez vos emails. »*

---

## **US 3 – Page d'accueil**

**En tant qu'** utilisateur non authentifié **, je souhaite** avoir une page d'accueil **afin de** pouvoir m'authentifier ou m'enregistrer.

### **Détails**

* La page d'accueil présente les **fonctionnalités de l'application** :  
  *« Conventio : processus digitalisé d'établissement de conventions de stage »*  
* Dans une **barre de menu positionnée en haut de page** : un bouton **« S'enregistrer »** et un bouton **« Se connecter »**.  
* Répéter ces actions dans le **corps de la page d'accueil**.  
* Bouton **« S'enregistrer »** : redirige vers la page d'enregistrement d'un nouvel utilisateur.  
* Bouton **« Se connecter »** : redirige vers la page de connexion de l'application.

---

## **US 4 – Réinitialisation du mot de passe**

**En tant qu'** utilisateur **, je souhaite** pouvoir réinitialiser mon mot de passe **afin de** garantir un bon niveau de sécurité.

### **Détails**

Fonctionnalité de reset de mot de passe avec **2 cas d'utilisation** :

**1\. Utilisateur connecté qui souhaite modifier son mot de passe**

* Le mot de passe actuel doit être vérifié.  
* Saisie du mot de passe actuel et du nouveau mot de passe (**2 fois** pour contrôle).  
* Des messages informent l'utilisateur du **succès ou de l'échec** de la modification.

**2\. Utilisateur non connecté ayant oublié son mot de passe**

* Un **email est envoyé** dans la mailbox de l'utilisateur si le compte existe.  
* Un lien contenant un **token qui expire** permet d'accéder à un formulaire de saisie du nouveau mot de passe.

**Contraintes techniques :**

* S'appuyer sur le bundle **`symfonycasts/reset-password-bundle`** pour implémenter ces cas d'utilisation.  
* La politique de mot de passe doit s'appuyer sur la contrainte **`PasswordStrength` de Symfony** et respecter les recommandations de la CNIL : [https\://www\.cnil.fr/fr/mots-de-passe-recommandations-pour-maitriser-sa-securite](https://www.cnil.fr/fr/mots-de-passe-recommandations-pour-maitriser-sa-securite)

---

## **US 5 – Page « Profil »**

**En tant qu'** utilisateur **, je souhaite** avoir une page « profil » **afin de** pouvoir compléter les informations nécessaires à l'utilisation.

### **Détails**

Page profil **quasi identique pour étudiant ou professeur**, affichant un formulaire :

* champ **Nom** : affiche le nom de l'utilisateur (modifiable) – **obligatoire**  
* champ **Prénom** : affiche le prénom de l'utilisateur (modifiable) – **obligatoire**  
* champ **Email** : affiche l'email (**non modifiable, grisé**) – **obligatoire**  
* champ **Téléphone portable** (uniquement pour l'étudiant) – **obligatoire pour l'étudiant**, contrôle du **format international**  
* champ **Niveau** : liste de choix – **choix unique pour l'étudiant**, **choix multiples pour le professeur** – **obligatoire pour l'étudiant**  
* bouton **« Enregistrer »**

**Exigences :** tous les champs texte sont des **floating labels**.

