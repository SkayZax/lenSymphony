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

## URL des Jalons

| N° | URL                                                                                |
|----|------------------------------------------------------------------------------------|
| 1  | [Jalon1](https://gitlab.univ-artois.fr/hugo_cossart/lensymphony-web/-/tags/Jalon1) |
| 2  | [Jalon2](https://gitlab.univ-artois.fr/hugo_cossart/lensymphony-web/-/tags/Jalon2) |
| 3  | [Jalon3](https://gitlab.univ-artois.fr/hugo_cossart/lensymphony-web/-/tags/Jalon3) |
| 4  | [Jalon4](https://gitlab.univ-artois.fr/hugo_cossart/lensymphony-web/-/tags/Jalon4) |

---

## Utilisation de l'IA

L’IA a été utilisée comme assistant technique pour accélérer le développement de **LenSymphony-Web**, notamment pour générer des migrations et modèles Laravel, proposer des exemples de design Blade et aider à résoudre des bugs.


---

## Tableau des tâches

| Membre du groupe | Tâches réalisées                                                                                                                                                                                  | Tickets réalisés  | OK ? |
|------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|-------------------|------|
| Hugo             | Dictionnaire BDD                                                                                                                                                                                  | #2                | ✅    |
| Loick            | Design / Logo Recherche / Component / Accueil                                                                                                                                                     | #3                | ✅    |
| Mathis           | MCD MLD BDD                                                                                                                                                                                       | #1                | ✅    |
| Hugo             | Migration et Model                                                                                                                                                                                | #4                | ✅    |
| Mathis           | Seeders                                                                                                                                                                                           | #5                | ✅    |
| Loick            | Pages Statiques                                                                                                                                                                                   | #11               | ✅    |
| Hugo             | Implémentation Controller Accueil                                                                                                                                                                 | #12               | ✅    |
| Hugo             | Installation Fortify + Config                                                                                                                                                                     | #6                |      |
|                  | Création d’un composant modèle Blade pour l’authentification et des vues associées                                                                                                                | #7                |      |
| Hugo             | Ajout du controlleur Login et link dans les routes et vues Blade                                                                                                                                  | #13               |      |
|                  | La page profil utilisateur                                                                                                                                                                        | #8                |      |
| Hugo             | Gestion des rôles utilisateurs et des permissions                                                                                                                                                 | #9                |      |
| Mathis           | Adaptation des vues                                                                                                                                                                               | #10               |      |
| Loick ?          | Créer les vues d'après les consignes : vue profil, vue modifier profil, vue supprimer, vue -> partitions, modifier partitions, suppression, vue, creation -> arrangements, suppression, modifier,creation |                   |      |


---
Dictionnaire de donnée
##  Dictionnaire de données

###  Table `users`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique de l’utilisateur |
| nom_utilisateur | varchar(50) | NOT NULL | Nom d’utilisateur |
| email | varchar(50) | NOT NULL, UNIQUE | Adresse e-mail |
| mot_de_passe | varchar(255) | NOT NULL | Mot de passe haché |
| avatar | varchar(255) | NULL | Image de profil |
| role | enum('visiteur','utilisateur','arrangeur','admin') | NOT NULL, DEFAULT `utilisateur` | Rôle de l’utilisateur |
| date_creation | timestamp | DEFAULT CURRENT_TIMESTAMP | Date de création |
| date_modification | timestamp | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Dernière modification |
| email_validé | boolean | DEFAULT false | Statut de validation de l’e-mail |

---

###  Table `partitions`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| titre | varchar(50) | NOT NULL | Titre de la partition |
| compositeur | varchar(50) | NOT NULL | Nom du compositeur |
| description | text | NULL | Description optionnelle |
| genre | varchar(20) | NOT NULL | Genre musical |
| fichier_musicxml | varchar(255) | NOT NULL | Lien vers le fichier MusicXML |
| date_ajout | timestamp | DEFAULT CURRENT_TIMESTAMP | Date d’ajout |
| date_modification | timestamp | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Date de dernière modification |
| popularité | int | DEFAULT 0 | Popularité calculée |
| id_createur | bigint | FK → users(id) | Créateur de la partition |

---

###  Table `arrangements`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| nom | varchar(50) | NOT NULL | Nom de l’arrangement |
| description | text | NULL | Description optionnelle |
| fichier_audio | varchar(255) | NULL | Lien vers le fichier audio |
| date_ajout | timestamp | DEFAULT CURRENT_TIMESTAMP | Date d’ajout |
| date_modification | timestamp | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Date de dernière modification |
| popularité | int | DEFAULT 0 | Popularité calculée |
| id_partition | bigint | FK → partitions(id) | Partition associée |
| id_arrangeur | bigint | FK → users(id) | Arrangeur ayant créé l’arrangement |

---

###  Table `instruments`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| nom_instrument | varchar(50) | NOT NULL | Nom de l’instrument |

---

###  Table `arrangement_instrument`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| id_arrangement | bigint | FK → arrangements(id) | Arrangement associé |
| id_instrument | bigint | FK → instruments(id) | Instrument utilisé |
| nom_piste | varchar(50) | NOT NULL | Nom de la piste |

---

###  Table `commentaires`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| id_arrangement | bigint | FK → arrangements(id) | Arrangement commenté |
| id_utilisateur | bigint | FK → users(id) | Auteur du commentaire |
| titre | varchar(50) | NOT NULL | Titre du commentaire |
| texte | text | NOT NULL | Contenu |
| note | int | CHECK (note BETWEEN 0 AND 5) | Note attribuée |
| date_publication | timestamp | DEFAULT CURRENT_TIMESTAMP | Date de publication |
| date_modification | timestamp | DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP | Dernière modification |

---

###  Table `likes_dislikes`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| id_arrangement | bigint | FK → arrangements(id) | Arrangement concerné |
| id_utilisateur | bigint | FK → users(id) | Utilisateur |
| type | enum('like','dislike') | NOT NULL | Type de réaction |
| date_action | timestamp | DEFAULT CURRENT_TIMESTAMP | Date de l’action |

---

###  Table `contacts`

| Champ | Type | Contraintes | Description |
|------|------|------------|-------------|
| id | bigint | PK, auto-incrément | Identifiant unique |
| nom | varchar(50) | NOT NULL | Nom |
| email | varchar(50) | NOT NULL | Adresse e-mail |
| message | text | NOT NULL | Message |
| date_envoi | timestamp | DEFAULT CURRENT_TIMESTAMP | Date d’envoi |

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
