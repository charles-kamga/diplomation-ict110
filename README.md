# Application de Gestion des Dossiers de Diplomation

Une application web complète pour la gestion des dossiers de diplomation des étudiants, développée avec HTML, CSS, JavaScript, PHP et MySQL.

## 🚀 Fonctionnalités

### Gestion des Étudiants
- ✅ Ajout, modification et suppression d'étudiants
- ✅ Recherche d'étudiants
- ✅ Affichage des détails complets

### Gestion des Dossiers
- ✅ Suivi des pièces requises pour chaque étudiant
- ✅ **Nouveau : Upload de fichiers PDF pour chaque pièce**
- ✅ **Nouveau : Consultation des PDF uploadés**
- ✅ **Nouveau : Suppression des fichiers PDF**
- ✅ Indicateur visuel du statut des dossiers (complet/incomplet)

### Tableau de Bord
- ✅ Statistiques en temps réel
- ✅ Vue d'ensemble des dossiers complets et incomplets
- ✅ Liste des étudiants récents

## 📋 Pièces de Dossier Gérées

1. **Acte de naissance**
2. **Relevé de notes L1**
3. **Relevé de notes L2**
4. **Relevé de notes L3**
5. **Photo d'identité**
6. **Certificat de nationalité**
7. **Attestation de réussite**
8. **Fiche d'inscription**

## 🆕 Nouvelle Fonctionnalité : Gestion des PDF

### Upload de Fichiers
- **Format accepté** : PDF uniquement
- **Taille maximale** : 10MB par fichier
- **Sécurité** : Validation du type MIME et de l'extension
- **Stockage sécurisé** : Fichiers stockés dans un dossier protégé
- **Logique métier** : **L'upload d'un PDF marque automatiquement la pièce comme présente**

### Consultation des PDF
- **Accès direct** : Ouverture dans un nouvel onglet
- **Sécurité** : Accès contrôlé via l'API
- **Interface intuitive** : Boutons "Voir PDF" pour chaque pièce

### Gestion des Fichiers
- **Suppression sécurisée** : Suppression du fichier physique et mise à jour de la base
- **Logique métier** : **La suppression d'un PDF marque automatiquement la pièce comme absente**
- **Indicateurs visuels** : Icône de trombone pour les pièces avec PDF
- **Confirmation** : Demande de confirmation avant suppression

### Règles Métier Importantes
- ✅ **Une pièce ne peut être présente que si un PDF est uploadé**
- ✅ **L'upload d'un PDF marque automatiquement la pièce comme présente**
- ✅ **La suppression d'un PDF marque automatiquement la pièce comme absente**
- ✅ **Impossible de marquer une pièce comme présente sans PDF**

## 🛠️ Installation

### Prérequis
- XAMPP (Apache + MySQL + PHP)
- Navigateur web moderne

### Étapes d'Installation

1. **Cloner ou télécharger le projet**
   ```bash
   # Placer le projet dans le dossier htdocs de XAMPP
   C:\xampp\htdocs\diplomation\
   ```

2. **Démarrer XAMPP**
   - Lancer le panneau de contrôle XAMPP
   - Démarrer Apache et MySQL

3. **Configurer la base de données**
   ```bash
   # Option 1 : Utiliser le script de configuration
   http://localhost/diplomation/setup.php
   
   # Option 2 : Exécuter le script SQL directement
   # Importer database_setup.sql dans phpMyAdmin
   ```

4. **Mettre à jour la base de données pour les PDF**
   ```bash
   # Exécuter le script de mise à jour
   http://localhost/diplomation/update_database.php
   ```

5. **Accéder à l'application**
   ```
   http://localhost/diplomation/
   ```

## 📁 Structure du Projet

```
diplomation/
├── api/
│   ├── config/
│   │   └── database.php          # Configuration de la base de données
│   ├── etudiants.php             # API de gestion des étudiants
│   ├── pieces.php                # API de gestion des pièces
│   └── upload_piece.php          # 🆕 API d'upload des PDF
├── assets/
│   ├── css/
│   │   └── style.css             # Styles de l'application
│   └── js/
│       └── app.js                # Logique JavaScript
├── uploads/
│   ├── .htaccess                 # 🆕 Sécurité du dossier upload
│   └── pieces/                   # 🆕 Stockage des PDF
├── config.php                    # Configuration générale
├── database_setup.sql            # Script de création de la base
├── update_database.php           # 🆕 Script de mise à jour
├── index.html                    # Interface principale
└── README.md                     # Documentation
```

## 🔧 Configuration

### Base de Données
Modifiez `api/config/database.php` si nécessaire :
```php
private $host = 'localhost';
private $db_name = 'diplomation_db';
private $username = 'root';
private $password = '';
```

### Upload de Fichiers
- **Dossier d'upload** : `uploads/pieces/`
- **Taille maximale** : 10MB (configurable dans `upload_piece.php`)
- **Types autorisés** : PDF uniquement

## 🚀 Utilisation

### Ajouter un Étudiant
1. Cliquer sur "Ajouter" dans la navigation
2. Remplir le formulaire avec les informations de l'étudiant
3. Cliquer sur "Enregistrer"

### Gérer les Pièces de Dossier
1. Cliquer sur un étudiant pour voir ses détails
2. Pour chaque pièce :
   - **Si absente** : Cliquer sur "Upload PDF" et sélectionner le fichier
   - **Si présente** : Cliquer sur "Voir PDF" pour consulter ou "Supprimer" pour retirer

### Consulter les Statistiques
- **Tableau de bord** : Vue d'ensemble des statistiques
- **Dossiers complets** : Liste des étudiants avec dossiers complets
- **Dossiers incomplets** : Liste des étudiants avec pièces manquantes

## 🔒 Sécurité

### Upload de Fichiers
- ✅ Validation du type MIME
- ✅ Vérification de l'extension
- ✅ Limitation de la taille
- ✅ Noms de fichiers sécurisés
- ✅ Stockage dans un dossier protégé

### Accès aux Fichiers
- ✅ Contrôle d'accès via l'API
- ✅ Protection du dossier d'upload
- ✅ Validation des permissions

## 🐛 Dépannage

### Problèmes Courants

1. **Erreur "Failed to fetch"**
   - Vérifier que XAMPP est démarré
   - Accéder via `http://localhost/` et non `file:///`

2. **Erreur d'upload de PDF**
   - Vérifier que le fichier est bien un PDF
   - Vérifier que la taille ne dépasse pas 10MB
   - Exécuter `update_database.php` si pas encore fait

3. **Impossible de consulter un PDF**
   - Vérifier que le fichier existe physiquement
   - Vérifier les permissions du dossier `uploads/`

### Logs d'Erreur
- **Apache** : `C:\xampp\apache\logs\error.log`
- **PHP** : Erreurs affichées directement dans l'interface

## 📝 Notes de Version

### Version 2.0 (Actuelle)
- ✅ Ajout de la gestion des fichiers PDF
- ✅ Upload sécurisé de documents
- ✅ Consultation des PDF
- ✅ Interface améliorée pour la gestion des pièces

### Version 1.0
- ✅ Gestion de base des étudiants
- ✅ Suivi des pièces de dossier
- ✅ Interface de tableau de bord

## 🤝 Contribution

Pour contribuer au projet :
1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est développé pour l'Université de Yaoundé I, Département ICT-L1.

---

**Développé avec ❤️ pour la gestion efficace des dossiers de diplomation** 