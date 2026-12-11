# Conventio – Modèle de données (Symfony / Doctrine)

## Consigne pour l'IA

À partir de ce document, génère dans un projet **Symfony** (PhpStorm) :
- les **entités Doctrine** (attributs PHP 8, `src/Entity`) avec leurs repositories ;
- les **relations** exactement comme décrites ci-dessous ;
- la **migration** (`make:migration`) pour la base de données.

Conventions : noms de classes en PascalCase anglais, propriétés en camelCase, `id` auto-incrémenté (clé primaire) sur chaque entité, dates en `DateTimeImmutable`.

---

## Diagramme (Mermaid)

```mermaid
classDiagram
    class User {
        +string email
        +string name
        +string password
        +string role
    }
    class Student {
        +string personalEmail
    }
    class Professor
    class Level {
        +int id
        +string levelCode
        +string levelName
    }
    class InternshipDate {
        +int id
        +date startDate
        +date endDate
    }
    class Contract {
        +int id
        +int status
        +bool deplacement
        +bool transportFeeTaken
        +bool lunchTaken
        +bool hostTaken
        +bool bonus
        +json workHours
        +string plannedActivies
        +string sharingToken
        +datetime tokenExpDate
        +string pdfUnsigned
        +string pdfSigned
        +string addressInternship
        +string postalCodeInternship
        +string cityInternship
        +string countryInternship
    }
    class ContractDate {
        +int id
        +date startDate
        +date endDate
    }
    class Tutor {
        +int id
        +string name
        +string telMobile
        +string telOther
    }
    class Organisation {
        +int id
        +string name
        +string addressHq
        +string postalCodeHq
        +string cityHq
        +string countryHq
        +string website
        +string siret
        +string respName
        +string respFunction
        +string respEmail
        +string respPhone
        +string insuranceName
        +string insuranceContract
    }
    class Parameters {
        +int id
        +string provisorName
        +string provisorEmail
        +string ddfptName
        +string ddfptTel
        +string ddfptEmail
        +string emailFormatStudent
        +string emailFormatProf
    }

    User <|-- Student
    User <|-- Professor
    Level "1" -- "0..*" Student
    Level "0..*" -- "0..*" Professor
    Level "1" -- "0..*" InternshipDate
    Student "1" -- "0..*" Contract
    Contract "1" -- "0..*" ContractDate
    Tutor "1" -- "0..*" Contract
    Organisation "1" -- "0..*" Tutor
    Organisation "1" -- "0..*" Contract
```

---

## Entités

### User (classe mère)
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| email | string (unique) |
| name | string |
| password | string |
| role | string (ou `roles` en json) |

- **Héritage** : `Student` et `Professor` héritent de `User`.
- Stratégie conseillée : **Single Table Inheritance** (`#[ORM\InheritanceType('SINGLE_TABLE')]`) avec colonne discriminante `type` (`student` / `professor`). User implémente `UserInterface` et `PasswordAuthenticatedUserInterface`.

### Student (hérite de User)
| Champ | Type |
|---|---|
| personalEmail | string |

### Professor (hérite de User)
Aucun attribut propre.

### Level
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| levelCode | string |
| levelName | string |

### InternshipDate
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| startDate | date |
| endDate | date |

### Contract
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| status | int |
| deplacement | bool |
| transportFeeTaken | bool |
| lunchTaken | bool |
| hostTaken | bool |
| bonus | bool |
| workHours | json |
| plannedActivies | string (text) |
| sharingToken | string |
| tokenExpDate | datetime |
| pdfUnsigned | string |
| pdfSigned | string |
| addressInternship | string |
| postalCodeInternship | string |
| cityInternship | string |
| countryInternship | string |

> Remarque : `plannedActivies` est écrit ainsi dans le diagramme (faute de frappe probable pour `plannedActivities`). À corriger si souhaité.

### ContractDate
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| startDate | date |
| endDate | date |

### Tutor
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| name | string |
| telMobile | string |
| telOther | string (nullable) |

### Organisation
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| name | string |
| addressHq | string |
| postalCodeHq | string |
| cityHq | string |
| countryHq | string |
| website | string |
| siret | string |
| respName | string |
| respFunction | string |
| respEmail | string |
| respPhone | string |
| insuranceName | string |
| insuranceContract | string |

### Parameters (entité isolée, sans relation)
| Champ | Type |
|---|---|
| id | int (PK, auto) |
| provisorName | string |
| provisorEmail | string |
| ddfptName | string |
| ddfptTel | string |
| ddfptEmail | string |
| emailFormatStudent | string |
| emailFormatProf | string |

---

## Relations

| # | Relation | Cardinalité | Côté propriétaire (FK) |
|---|---|---|---|
| 1 | `Student` → `Level` | Un Level a **0..\*** Student ; un Student a **1** Level | `Student.level` (ManyToOne) |
| 2 | `Professor` ↔ `Level` | **0..\* ↔ 0..\*** | ManyToMany (table de jointure `professor_level`) |
| 3 | `InternshipDate` → `Level` | Un Level a **0..\*** InternshipDate ; une InternshipDate a **1** Level | `InternshipDate.level` (ManyToOne) |
| 4 | `Contract` → `Student` | Un Student a **0..\*** Contract ; un Contract a **1** Student | `Contract.student` (ManyToOne) |
| 5 | `ContractDate` → `Contract` | Un Contract a **0..\*** ContractDate ; une ContractDate a **1** Contract | `ContractDate.contract` (ManyToOne) |
| 6 | `Contract` → `Tutor` | Un Tutor a **0..\*** Contract ; un Contract a **1** Tutor | `Contract.tutor` (ManyToOne) |
| 7 | `Tutor` → `Organisation` | Une Organisation a **0..\*** Tutor ; un Tutor a **1** Organisation | `Tutor.organisation` (ManyToOne) |
| 8 | `Contract` → `Organisation` | Une Organisation a **0..\*** Contract ; un Contract a **1** Organisation | `Contract.organisation` (ManyToOne) |

### Côté inverse (OneToMany)
- `Level::$students`, `Level::$internshipDates`, `Level::$professors` (ManyToMany inverse)
- `Student::$contracts`
- `Contract::$contractDates`
- `Tutor::$contracts`
- `Organisation::$tutors`, `Organisation::$contracts`

---

## Commandes Symfony suggérées

```bash
php bin/console make:entity            # pour chaque entité
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```
