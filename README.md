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

| Membre du groupe | Tâches réalisées                              | Tickets réalisés | OK ? |
|------------------|-----------------------------------------------|------------------|------|
| Hugo             | Dictionnaire BDD                              | #2               | ✅    |
| Loick            | Design / Logo Recherche / Component / Accueil | #3               |      |
| Mathis           | MCD MLD BDD                                   | #1               |      |
| Hugo                | Migration et Model                            | #4               |      |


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
```

## Diagramme UML MLD de la BDD
```plantuml
' Configuration de l'affichage pour ressembler à un schéma relationnel
!theme plain
hide circle
skinparam linetype ortho

' --- Entités (Tables) ---

entity "users" as user {
  *id : BIGINT <<PK>>
  --
  username : VARCHAR(50) <<Unique>>
  email : VARCHAR(50) <<Unique>>
  password : VARCHAR(255)
  avatar : VARCHAR(255)
  role : ENUM('user', 'arranger', 'admin')
  email_verified_at : DATETIME
  created_at : DATETIME
  updated_at : DATETIME
}

entity "partitions" as partition {
  *id : BIGINT <<PK>>
  --
  *user_id : BIGINT <<FK>>
  title : VARCHAR(50)
  composer : VARCHAR(50)
  description : TEXT
  genre : VARCHAR(20)
  file_musicxml : VARCHAR(255)
  file_pdf : VARCHAR(255)
  popularity : INTEGER
  created_at : DATETIME
  updated_at : DATETIME
}

entity "arrangements" as arrangement {
  *id : BIGINT <<PK>>
  --
  *partition_id : BIGINT <<FK>>
  *user_id : BIGINT <<FK>>
  title : VARCHAR(50)
  description : TEXT
  file_audio : VARCHAR(255)
  popularity : INTEGER
  created_at : DATETIME
  updated_at : DATETIME
}

entity "instruments" as instrument {
  *id : BIGINT <<PK>>
  --
  name : VARCHAR(50)
}

entity "tracks" as track {
  *id : BIGINT <<PK>>
  --
  *arrangement_id : BIGINT <<FK>>
  *instrument_id : BIGINT <<FK>>
  track_name : VARCHAR(255)
}

entity "comments" as comment {
  *id : BIGINT <<PK>>
  --
  *user_id : BIGINT <<FK>>
  *arrangement_id : BIGINT <<FK>>
  title : VARCHAR(255)
  content : TEXT
  rating : INTEGER
  created_at : DATETIME
  updated_at : DATETIME
}

entity "votes" as vote {
  *id : BIGINT <<PK>>
  --
  *user_id : BIGINT <<FK>>
  *arrangement_id : BIGINT <<FK>>
  type : ENUM('like', 'dislike')
  created_at : DATETIME
}

entity "contacts" as contact {
  *id : BIGINT <<PK>>
  --
  name : VARCHAR(255)
  email : VARCHAR(255)
  message : TEXT
  sent_at : DATETIME
}

' --- Relations (Clés étrangères) ---

' Un user crée des partitions
user ||..o{ partition : "1,n"

' Un user crée des arrangements
user ||..o{ arrangement : "1,n"

' Une partition contient des arrangements
partition ||..o{ arrangement : "1,n"

' Un arrangement a des pistes (tracks)
arrangement ||..o{ track : "1,n"

' Une piste est liée à un instrument
instrument ||..o{ track : "1,n"

' Un user écrit des commentaires
user ||..o{ comment : "0,n"

' Un arrangement reçoit des commentaires
arrangement ||..o{ comment : "0,n"

' Un user donne des votes
user ||..o{ vote : "0,n"

' Un arrangement reçoit des votes
arrangement ||..o{ vote : "0,n"
```
