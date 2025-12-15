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

| Membre du groupe | Tâches réalisées | Tickets réalisés | Visé par |
|------------------|------------------|------------------|----------|


---

## Diagramme UML BDD
```plantuml
' Configuration de l'affichage
skinparam classAttributeIconSize 0
skinparam classBackgroundColor white
skinparam classBorderColor black

' --- Classes ---

class User {
- id : Integer
- username : String {50 chars max, unique}
- email : String {50 chars max, unique}
- password : String {hashed}
- avatar : String {path, nullable}
- role : String {enum: 'user', 'arranger', 'admin'}
- email_verified_at : DateTime {nullable}
- remember_token : String {nullable}
- created_at : DateTime
- updated_at : DateTime
  }

class Partition {
- id : Integer
- title : String {5 min, 50 max}
- composer : String {5 min, 50 max}
- description : Text {500 chars max, nullable}
- genre : String {20 chars max}
- file_musicxml : String {path}
- file_pdf : String {path, nullable}
- created_at : DateTime
- updated_at : DateTime
  }

class Arrangement {
- id : Integer
- title : String {5 min, 50 max}
- description : Text {500 chars max, nullable}
- file_audio : String {path, nullable}
- created_at : DateTime
- updated_at : DateTime
  }

class Instrument {
- id : Integer
- name : String
  }

class Track {
' Table de liaison / Entité faible pour gérer les pistes
- id : Integer
- track_name : String {nom de la piste dans le XML}
  }

class Comment {
- id : Integer
- title : String
- content : Text {500 chars max}
- rating : Integer {note}
- created_at : DateTime
- updated_at : DateTime
  }

class Vote {
' Pour gérer les Likes et Dislikes
- id : Integer
- type : String {enum: 'like', 'dislike'}
- created_at : DateTime
  }

' --- Relations ---

User "1" -- "*" Partition : Importe >
User "1" -- "*" Arrangement : Crée >
Partition "1" *-- "*" Arrangement : Possède >
Arrangement "1" *-- "*" Track : Comporte >
Track "*" -- "1" Instrument : Utilise >
User "1" -- "*" Comment : Poste >
Arrangement "1" *-- "*" Comment : Reçoit >
User "1" -- "*" Vote : Émet >
Arrangement "1" *-- "*" Vote : Reçoit >

```
