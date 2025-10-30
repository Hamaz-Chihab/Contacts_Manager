# 📇 Gestion de Contacts - PHP MVC
Application web de gestion de contacts développée en **PHP** avec le modèle **MVC** et **DAO**.  
Permet de **créer, lire, modifier, supprimer et rechercher** des contacts facilement.

---

## 🚀 Fonctionnalités

- Ajouter un contact (Nom, Prénom, Email, Téléphone)  
- Modifier un contact existant  
- Supprimer un contact avec confirmation  
- Afficher la liste et les détails d’un contact  
- Rechercher par nom, prénom, email ou téléphone  
- Interface simple et agréable avec **CSS** et interactions **JavaScript**  


## 🗂 Structure du projet
---
```
contacts_project/
├── index.php                 # Point d'entrée et routeur MVC
├── controllers/              # Contrôleurs
│   ├── ContactController.php
│   └── ...
├── views/                    # Vues HTML/PHP
│   ├── liste.php
│   ├── ajouter.php
│   └── ...
├── src/
│   ├── Model/               # Classes Modèles
│   │   ├── Contact.php
│   │   └── ...
│   └── DAO/                 # Accès BDD via PDO
│       ├── ContactDAO.php
│       └── ...
├── assets/
│   ├── css/                 # Styles
│   │   └── styles.css       # Fichier CSS unifié
│   └── js/                  # Scripts JavaScript
│       └── ...
├── db.php                   # Connexion BDD
├── .env                     # Configuration BDD (à créer)
├── .env.example             # Exemple de configuration
├── .gitignore              # Fichiers à ignorer
└── README.md               # Documentation
---
```
## ⚙️ Installation

1. **Cloner le dépôt :**

```bash
git clone https://github.com/Hamaz-Chihab/Contacts_Manager.git
cd contacts_project
```
2 .**Configurer la base de données dans .env :**
```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=contacts
DB_USER=root
DB_PASS=
DB_INIT=true
 ```
3. **Lancer le serveur PHP intégré :**
```
php -S localhost:8000
```

4. **Accéder à l’application :**
```
http://localhost:8000/index.php
```
