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

## Utilisation de l'IA

L’IA a été utilisée comme assistant technique pour accélérer le développement de **LenSymphony-Web**, notamment pour générer des migrations et modèles Laravel, proposer des exemples de design Blade et aider à résoudre des bugs.


---

## Tableau des tâches

| Membre du groupe | Tâches réalisées                                                                   | Tickets réalisés | OK ? |
|------------------|------------------------------------------------------------------------------------|------------------|------|
| Hugo             | Dictionnaire BDD                                                                   | #2               | ✅   |
| Loick            | Design / Logo Recherche / Component / Accueil                                      | #3               | ✅   |
| Mathis           | MCD MLD BDD                                                                        | #1               | ✅   |
| Hugo             | Migration et Model                                                                 | #4               | ✅   |
| Mathis           | Seeders                                                                            | #5               | ✅   |
| Loick            | Pages Statiques                                                                    | #11              |      |
| Hugo             | Implémentation Controller Accueil                                                  | #12              | ✅   |
| Hugo             | Installation Fortify + Config                                                      | #6               |      |
|                  | Création d’un composant modèle Blade pour l’authentification et des vues associées | #7               |      |
|                  | La page profil utilisateur                                                         | #8               |      |
|                  | Gestion des rôles utilisateurs et des permissions                                  | #9               |      |
|                  | Adaptation des vues                                                                | #10              |      |
|                  |                                                                                    |                  |      |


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
- title : String {50 max}
- description : Text {nullable}
- file_audio : String {path, nullable}
- popularity : Integer {default 0}
- created_at : DateTime
- updated_at : DateTime
}

class Instrument {
- name : String {50 max}
}

class Track {
- track_name : String {Nom de la piste}
}

class Comment {
- title : String
- content : Text
- rating : Integer {0 to 5}
- created_at : DateTime
- updated_at : DateTime
}

class Vote {
- type : Enum {'like', 'dislike'}
- created_at : DateTime
}

class Contact {
- name : String
- email : String
- message : Text
- sent_at : DateTime
}

' --- Relations ---

User "1" -- "*" Partition : Crée/Importe >
User "1" -- "*" Arrangement : Arrange >
Partition "1" *-- "*" Arrangement : Possède >
User "1" -- "*" Comment : Écrit >
Arrangement "1" *-- "*" Comment : Reçoit >

' Pivot Track comme association class
Arrangement "*" -- "*" Instrument : Joue >
(Arrangement, Instrument) .. Track

' Pivot Vote
User "1" *-- "*" Arrangement : Émet >
(User, Arrangement) .. Vote

```

## Diagramme UML MLD de la BDD
```plantuml
skinparam classAttributeIconSize 0
skinparam classBackgroundColor white
skinparam classBorderColor black
skinparam shadowing false

class User {
+ id : BigInt <<PK>>
- username : String {50, unique}
- email : String {50, unique}
- password : String
- avatar : String {nullable}
- role : Enum {user, arranger, admin}
- email_verified_at : DateTime {nullable}
- created_at : DateTime
- updated_at : DateTime
}

class Partition {
+ id : BigInt <<PK>>
- title : String {50}
- composer : String {50}
- description : Text {nullable}
- genre : String {20}
- file_musicxml : String
- file_pdf : String {nullable}
- popularity : Integer {default 0}
- user_id : BigInt <<FK>> → User.id
- created_at : DateTime
- updated_at : DateTime
}

class Arrangement {
+ id : BigInt <<PK>>
- title : String {50}
- description : Text {nullable}
- file_audio : String {nullable}
- popularity : Integer {default 0}
- user_id : BigInt <<FK>> → User.id
- partition_id : BigInt <<FK>> → Partition.id
- created_at : DateTime
- updated_at : DateTime
}

class Instrument {
+ id : BigInt <<PK>>
- name : String {50}
}

class Track {
+ arrangement_id : BigInt <<FK>> → Arrangement.id
+ instrument_id : BigInt <<FK>> → Instrument.id
- track_name : String
- created_at : DateTime
PK (arrangement_id, instrument_id)
}

class Comment {
+ id : BigInt <<PK>>
- title : String
- content : Text
- rating : Integer {0..5}
- user_id : BigInt <<FK>> → User.id
- arrangement_id : BigInt <<FK>> → Arrangement.id
- created_at : DateTime
- updated_at : DateTime
}

class Vote {
+ user_id : BigInt <<FK>> → User.id
+ arrangement_id : BigInt <<FK>> → Arrangement.id
- type : Enum {'like', 'dislike'}
- created_at : DateTime
PK (user_id, arrangement_id)
}

class Contact {
+ id : BigInt <<PK>>
- name : String
- email : String
- message : Text
- sent_at : DateTime
}

' --- Relations ---

User "1" -- "*" Partition : Crée/Importe >
User "1" -- "*" Arrangement : Arrange >
Partition "1" -- "*" Arrangement : Possède >
User "1" -- "*" Comment : Écrit >
Arrangement "1" -- "*" Comment : Reçoit >

Arrangement "1" -- "*" Track
Instrument "1" -- "*" Track

User "1" -- "*" Vote
Arrangement "1" -- "*" Vote
```
