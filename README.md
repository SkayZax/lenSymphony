# 🎵 LenSymphony-Web

**Projet Laravel – Application web de gestion de partitions et arrangements musicaux**

---

## Équipe de développement

| Nom | Rôle |
|-----|------|
| Hugo Cossart | Développeur / Chef de projet |
| Mathis Poirier | Développeur |
| Loïck Davi | Développeur |

---

## Tableau des tâches

| Membre du groupe | Tâches réalisées       | Tickets réalisés | OK ? |
|------------------|------------------------|------------------|------|
| Hugo             | Dictionnaire BDD       | #2               |  ✅    |
| Loick            | Design / Logo Recherche | -                |      |
| Mathis           | MCD MLD BDD            | #1               |      |



---

## Diagramme UML MCD de la BDD
```plantuml
' Configuration de l'affichage
skinparam classAttributeIconSize 0
skinparam classBackgroundColor white
skinparam classBorderColor black
skinparam shadowing false

' --- Classes ---

class User {
- id : BigInt
- username : String {50 chars max, unique}
- email : String {50 chars max, unique}
- password : String {hashed}
- avatar : String {path, nullable}
- role : Enum {user, arranger, admin}
- email_verified_at : DateTime {nullable}
- created_at : DateTime
- updated_at : DateTime
  }

class Partition {
- id : BigInt
- title : String {50 max}
- composer : String {50 max}
- description : Text {nullable}
- genre : String {20 chars max}
- file_musicxml : String {path}
- file_pdf : String {path, nullable}
- popularity : Integer {default 0}
- created_at : DateTime
- updated_at : DateTime
  }

class Arrangement {
- id : BigInt
- title : String {50 max}
- description : Text {nullable}
- file_audio : String {path, nullable}
- popularity : Integer {default 0}
- created_at : DateTime
- updated_at : DateTime
  }

class Instrument {
- id : BigInt
- name : String {50 max}
  }

class Track {
' Correspond à arrangement_instrument
- id : BigInt
- track_name : String {Nom de la piste}
  }

class Comment {
- id : BigInt
- title : String
- content : Text
- rating : Integer {0 to 5}
- created_at : DateTime
- updated_at : DateTime
  }

class Vote {
- id : BigInt
- type : Enum {'like', 'dislike'}
- created_at : DateTime
  }

class Contact {
- id : BigInt
- name : String
- email : String
- message : Text
- sent_at : DateTime
  }

' --- Relations ---

User "1" -- "*" Partition : Crée/Importe >
User "1" -- "*" Arrangement : Arrange >
Partition "1" *-- "*" Arrangement : Possède >
Arrangement "1" *-- "*" Track : Composé de >
Track "*" -- "1" Instrument : Joué par >
User "1" -- "*" Comment : Écrit >
Arrangement "1" *-- "*" Comment : Reçoit >
User "1" -- "*" Vote : Émet >
Arrangement "1" *-- "*" Vote : Reçoit >
@enduml
```
<<<<<<< Updated upstream

## Diagramme UML MLD de la BDD
```plantuml

```
=======
```mermaid
erDiagram
    %% MLD - Modèle Logique de Données

    USERS {
        BigInt id PK
        String username
        String email
        String password
        String role
    }

    PARTITIONS {
        BigInt id PK
        BigInt user_id FK "Author"
        String title
        String genre
    }

    ARRANGEMENTS {
        BigInt id PK
        BigInt partition_id FK "Parent Partition"
        BigInt user_id FK "Arranger"
        String title
        String file_audio
    }

    INSTRUMENTS {
        BigInt id PK
        String name
    }

    TRACKS {
        BigInt id PK
        BigInt arrangement_id FK
        BigInt instrument_id FK
        String track_name
    }

    COMMENTS {
        BigInt id PK
        BigInt user_id FK
        BigInt arrangement_id FK
        Text content
        Integer rating
    }

    VOTES {
        BigInt id PK
        BigInt user_id FK
        BigInt arrangement_id FK
        Enum type
    }

    CONTACTS {
        BigInt id PK
        String email
        Text message
    }

    %% Relations avec cardinalités (1,n)
    USERS ||--o{ PARTITIONS : "creates"
    USERS ||--o{ ARRANGEMENTS : "arranges"
    USERS ||--o{ COMMENTS : "writes"
    USERS ||--o{ VOTES : "casts"

    PARTITIONS ||--o{ ARRANGEMENTS : "has"

    ARRANGEMENTS ||--o{ TRACKS : "contains"
    ARRANGEMENTS ||--o{ COMMENTS : "receives"
    ARRANGEMENTS ||--o{ VOTES : "receives"

    INSTRUMENTS ||--o{ TRACKS : "played_by"
>>>>>>> Stashed changes
