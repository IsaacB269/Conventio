# **Doctrine : entités et associations avec `make:entity`**

> Objectif : savoir créer des entités avec MakerBundle, comprendre chaque type d'association, et choisir la bonne stratégie d'héritage.

## **1\. Prérequis et outillage**

Dans un projet Symfony installé avec Symfony CLI (version webapp), tout est déjà prêt :

* **Doctrine ORM** (`doctrine/doctrine-bundle`) : le mappeur objet-relationnel. Il fait correspondre vos classes PHP ("entités") à des tables SQL.  
* **MakerBundle** (`symfony/maker-bundle`) : fournit les commandes de génération, dont `make:entity`.  
* **Migrations** (`doctrine/doctrine-migrations-bundle`) : versionne les changements de structure de la base.

Aucune configuration manuelle n'est nécessaire : les recettes Flex installent et configurent tout.

## **2\. Créer une entité**

Une entité est une **classe PHP ordinaire** que Doctrine va persister. Chaque classe correspond à une table, chaque propriété (persistée) à une colonne.

```sh
symfony console make:entity Student
```

La commande est **interactive** : elle vous demande le nom, puis chaque attribut.

```
 Your entity class name: Student

 New property name (press <return> to stop adding fields):
 > personalEmail

 Field type (enter ? to see all types) [string]:
 > string

 Field length [255]:
 > 180

 Can this field be null in the database (nullable) (yes/no) [no]:
 > no
```

Points importants :

* Tapez `?` à la question du type pour voir la liste : `string`, `text`, `integer`, `decimal`, `boolean`, `date`, `datetime_immutable`, `json`…  
* `datetime_immutable` est préférable à `datetime` : un objet `DateTimeImmutable` ne peut pas être modifié par accident.  
* La classe générée vit dans `src/Entity/`. Ses getters/setters sont générés aussi.  
* La propriété `$id` est déjà présente, annotée avec les attributs PHP `#[ORM\Id]` et `#[ORM\GeneratedValue]`.

Ordre de travail à respecter, **toujours le même** :

1. `make:entity` : créer ou modifier les entités (relancer la commande sur une entité existante pour ajouter des champs).  
2. Vérifier la différence de structure :

```sh
symfony console doctrine:schema:validate   # info: la base n'est pas à jour
```

4. Générer une migration :

```sh
 symfony console make:migration
```

6.   
   L'exécuter :

```sh
 symfony console doctrine:migrations:migrate
```

> **Règle d'or** : on ne modifie jamais la base directement dans phpMyAdmin ou en SQL. On passe par les entités puis on migre. La base est une conséquence du modèle, pas l'inverse.

## **3\. Types de champs utiles**

| Besoin | Type Doctrine | Colonne SQL |
| ----- | ----- | ----- |
| Texte court (nom, email) | `string` (+ length) | `VARCHAR(n)` |
| Texte long (description, activités) | `text` | `TEXT` (ou `JSON` si structuré) |
| Entier | `integer` | `INT` |
| Décimal (montant, taux) | `decimal` (+ precision/scale) | `NUMERIC` |
| Booléen (oui/non) | `boolean` | `BOOLEAN` / `TINYINT` |
| Date | `date_immutable` | `DATE` |
| Date \+ heure | `datetime_immutable` | `DATETIME` |
| Donnée structurée (horaires, rôles) | `json` | `JSON` |
| État à valeurs prédéfinies | `string` \+ PHP enum | `VARCHAR` |

Bonne pratique : pour un statut ou un rôle, utilisez une **enum PHP** backée par une colonne `string` (`#[ORM\Column(enumType: Status::class)]`). C'est typé, lisible, et le formulaire génère automatiquement une liste déroulante.

## 

## 

## 

## **4\. Les associations : laquelle choisir ?**

La commande `make:entity` crée aussi les associations. Quand vous ajoutez une propriété, proposez comme type `relation` (ou directement `ManyToOne`, etc.). Maker vous demande alors la cible, le nom de la propriété inverse, et la cardinalité.

```sh
symfony console make:entity Contract
 > New property name: student
 > Field type: ManyToOne
 > What class should this property point to: Student
 ...
```

### **4.1 ManyToOne / OneToMany (le plus courant)**

"Plusieurs contrats pour un étudiant" : côté Contract, la propriété porte la **clé étrangère** `student_id`.

```
erDiagram
    STUDENT ||--o{ CONTRACT : "signe"
    CONTRACT {
        int id PK
        int student_id FK
    }
    STUDENT {
        int id PK
        string name
    }
```

* `ManyToOne` : côté qui contient la FK. Obligatoire et suffisant pour que la relation existe.  
* `OneToMany` : la propriété inverse (`$contracts` dans `Student`), **optionnelle** mais pratique pour lire la collection.  
* `inversedBy` (côté ManyToOne) et `mappedBy` (côté OneToMany) se référencent mutuellement.

Exemple d'attributs générés côté `Contract` :

```php
#[ORM\ManyToOne(inversedBy: 'contracts')]
#[ORM\JoinColumn(nullable: false)]
private ?Student $student = null;
```

### **4.2 OneToOne**

"Un profil détaillé pour un utilisateur" : c'est un ManyToOne contraint à un seul élément, avec une colonne FK rendue **unique**.

```php
#[ORM\OneToOne(inversedBy: 'user')]
#[ORM\JoinColumn(unique: true, nullable: false)]
private ?StudentProfile $profile = null;
```

### **4.3 ManyToMany**

"Une convention a plusieurs missions ; une mission apparaît dans plusieurs conventions" : Doctrine crée la **table de jointure** pour vous.

```
erDiagram
    CONTRACT ||--o{ CONTRACT_MISSION : ""
    MISSION ||--o{ CONTRACT_MISSION : ""
    CONTRACT_MISSION {
        int contract_id PK, FK
        int mission_id PK, FK
    }
```

```php
#[ORM\ManyToMany(targetEntity: Mission::class)]
private Collection $missions;
```

Deux côtés propriétaires possibles : un seul doit porter `inversedBy`/`mappedBy`. Par défaut, **le premier côté créé par make:entity est le propriétaire** (celui qui porte la relation en base).

### 

### **4.4 Tableau de décision**

| Situation | Association |
| ----- | ----- |
| Plusieurs B pour un A | `ManyToOne` dans B (+ `OneToMany` inverse optionnelle dans A) |
| Au plus un B pour un A | `OneToOne` avec FK unique |
| Plusieurs B pour plusieurs A | `ManyToMany` |
| Compteur, quantité, date sur le lien lui-même | `ManyToMany` transformée en entité (`ContractMission`) |

**Cas fréquent** : si la relation doit porter des attributs propres \- cas de la classe-association \- (une quantité, un rôle, une date), ce n'est plus un ManyToMany : il faut le remplacer par une entité intermédiaire reliée en `ManyToOne` des deux côtés.

### **4.5 Pièges à connaître**

#### **a) Owning side : seul le côté propriétaire est écrit en base**

Le paramétrage se place dans les **attributs de la propriété**, pas de la classe. Le côté propriétaire porte `inversedBy`, le côté inverse porte `mappedBy` :

```php
// Contract.php : côté PROPRIÉTAIRE (celui qui porte la FK student_id)
#[ORM\ManyToOne(inversedBy: 'contracts')]
#[ORM\JoinColumn(nullable: false)]
private ?Student $student = null;

// Student.php : côté INVERSE (aucune colonne générée, accès en lecture seule côté base)
#[ORM\OneToMany(mappedBy: 'student', targetEntity: Contract::class)]
private Collection $contracts;
```

Si vous écrivez `$student->addContract($contract)` sans `$contract->setStudent($student)`, la FK reste `NULL` : **c'est toujours le propriétaire qu'il faut renseigner**.

#### **b) `nullable: false` : une FK obligatoire doit être renseignée avant le `flush()`**

```php
// Contract.php
#[ORM\ManyToOne(inversedBy: 'contracts')]
#[ORM\JoinColumn(nullable: false)]   // la colonne student_id sera NOT NULL
private ?Student $student = null;
```

Conséquence : ce code échoue avec une erreur SQL :

```php
$contract = new Contract();
$em->persist($contract);
$em->flush();   // erreur : student_id ne peut pas être NULL
```

Il faut `$contract->setStudent($student)` avant le `flush()`, ou laisser nullable le temps de la rédaction de la convention.

#### **c) Cascade : la politique de propagation se déclare sur la propriété, au niveau de l'association**

```php
// Option 1 : persist en cascade (créer la cible en même temps que le parent)
#[ORM\ManyToMany(targetEntity: Mission::class, cascade: ['persist'])]
private Collection $missions;

// Option 2 : suppression des orphelins (OneToOne/OneToMany uniquement)
#[ORM\OneToMany(mappedBy: 'user', targetEntity: SocialProfile::class, orphanRemoval: true)]
private Collection $profiles;
```

* `cascade: ['persist']` : pratique quand l'entité liée est créée dans le même formulaire que le parent.  
* `cascade: ['remove']` : **dangereux** : supprimer une convention supprimerait l'étudiant. À réserver aux relations de composition (une entité qui n'a pas de sens sans son parent, ex. `ContractDate` sans `Contract`).

#### **d) `fetch: 'EXTRA_LAZY'` : sur la propriété de collection**

```php
// Student.php
#[ORM\OneToMany(mappedBy: 'student', targetEntity: Contract::class, fetch: 'EXTRA_LAZY')]
private Collection $contracts;
```

Par défaut (`fetch: 'LAZY'`), appeler `$student->getContracts()` charge **toute** la collection en mémoire dès le premier accès. Avec `EXTRA_LAZY`, les opérations `->count()`, `->contains()`, `->isEmpty()` et les accès par index sont exécutés en SQL ciblé, sans tout charger :

```php
// Sans EXTRA_LAZY : SELECT * FROM contract WHERE student_id = ? (toutes les lignes)
// Avec EXTRA_LAZY : SELECT COUNT(*) FROM contract WHERE student_id = ?
$nb = $student->getContracts()->count();
```

À réserver aux collections potentiellement volumineuses ; pour une dizaine d'éléments, le `LAZY` par défaut suffit.

## 

## 

## 

## 

## 

## 

## 

## 

## **5\. L'héritage avec Doctrine**

Le besoin : plusieurs classes partagent des attributs (ex. `User` avec `email`, et `Student`, `Professor`). Doctrine propose trois stratégies, déclarées **sur la classe mère** avec l'attribut `#[ORM\InheritanceType]`.

```
classDiagram
    class User {
        +email
        +name
    }
    class Student {
        +personalEmail
    }
    class Professor {
    }
    User <|-- Student
    User <|-- Professor
```

### **5.1 MappedSuperclass : héritage sans entité**

```php
#[ORM\MappedSuperclass]
abstract class User { /* attributs communs */ }
```

*   
  La classe mère **n'est pas une table**, ni une entité : impossible de faire `$repo->getRepository(User::class)`.  
* Chaque fille a **sa propre table complète** (avec duplication des colonnes communes).  
* À utiliser pour factoriser du code (un `createdAt`, un `id`, des getters) quand on ne fait **jamais** de requête polymorphe.

### 

### 

### 

### 

### **5.2 Single Table Inheritance : une seule table**

```php
#[ORM\Entity]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'discr')]
#[ORM\DiscriminatorMap(['student' => Student::class, 'professor' => Professor::class])]
abstract class User { /* ... */ }
```

*   
  **Une seule table** `user` pour tout le monde, avec une colonne discriminante (`discr`) qui indique la classe concrète.  
* Les colonnes propres à chaque fille existent dans la table et valent `NULL` pour les autres classes.  
* Avantages : rapides (pas de jointure), requêtes polymorphes possibles (`getRepository(User::class)`).  
* Inconvénients : colonnes vides nombreuses, impossible d'avoir des colonnes `NOT NULL` propres à une fille, et la table grossit à chaque classe ajoutée.

### **5.3 Joined Table Inheritance : une table par classe**

```php
#[ORM\Entity]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'discr')]
#[ORM\DiscriminatorMap(['student' => Student::class, 'professor' => Professor::class])]
abstract class User { /* ... */ }
```

*   
  Une table `user` avec les champs communs et l'id, plus une table `student` et une table `professor`, chacune reprenant l'id comme clé primaire **et** clé étrangère.  
* Normalisé, pas de colonnes vides, contraintes `NOT NULL` respectées.  
* Inconvénient : chaque lecture d'une fille concrète est une **jointure** entre deux tables.

```
erDiagram
    USER ||--o| STUDENT : "id = id"
    USER ||--o| PROFESSOR : "id = id"
    USER {
        int id PK
        string discr
        string email
    }
    STUDENT {
        int id PK, FK
        string personal_email
    }
    PROFESSOR {
        int id PK, FK
    }
```

### **5.4 Choisir**

| Critère | MappedSuperclass | SINGLE\_TABLE | JOINED |
| ----- | ----- | ----- | ----- |
| Requêtes polymorphes (fetch sur la mère) | Non | Oui | Oui |
| Nombre de tables | Une par fille | Une seule | Une par classe |
| Colonnes `NOT NULL` dans les filles | Oui | Non | Oui |
| Volumétrie / performance | N/A | Meilleure | Jointures |
| Cas d'usage type | Code factorisé, vues séparées | Peu de filles, champs proches | Filles riches et distinctes |

**Pour le projet Conventio** : `Student` et `Professor` héritent de `User` avec `JOINED`, car les filles portent des données propres (`personalEmail`, relation vers `Level`) et les deux classes ont des contraintes fortes. Une entité comme `Tutor`, qui ne se connecte pas, n'hérite **pas** de `User` : c'est une entité autonome.

> **Attention** : une entité fille est une entité normale (avec `#[ORM\Entity]`), la classe mère est déclarée `abstract` et porte `#[ORM\Entity]` \+ la stratégie d'héritage. Les relations se définissent sur la classe qui porte les attributs concernés.

## **6\. Mémo final**

1. `make:entity` pour créer, relancer pour modifier : **jamais de SQL à la main**.  
2. `make:migration` puis `doctrine:migrations:migrate` : la base suit le code.  
3. Association \= choisir la cardinalité, puis laisser `make:entity` générer les deux côtés ; vérifier `inversedBy`/`mappedBy` et le côté propriétaire.  
4. Attributs sur le lien, compteur, date sur la relation : entité intermédiaire, pas un ManyToMany brut.  
5. Héritage : `MappedSuperclass` pour factoriser, `SINGLE_TABLE` ou `JOINED` (via `InheritanceType` \+ `DiscriminatorMap`) quand on veut du polymorphisme.

