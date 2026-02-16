# Solution pour l'erreur de base de données

## Problème identifié

L'erreur suivante s'affiche :
```
Erreur fatale : mysqli_sql_exception non interceptée : la table 'golden_digital_corporate.webtv_content' n'existe pas
```

## Cause du problème

La base de données `golden_digital_corporate` et/ou la table `webtv_content` n'ont pas été créées dans MySQL. Le fichier SQL existe (`golden_digital_corporate.sql`) mais n'a pas été importé.

## Solution

### Option 1 : Utiliser le script de vérification rapide

1. Ouvrez votre navigateur
2. Allez à : `http://localhost:8080/Golden%20Technology%20Corporate/check_database.php`
3. Ce script va :
   - Vérifier si la base de données existe
   - Créer la base de données si nécessaire
   - Créer la table `webtv_content` manquante
   - Insérer des données d'exemple

### Option 2 : Import complet de la base de données

1. Ouvrez votre navigateur
2. Allez à : `http://localhost/Golden%20Technology%20Corporate/import_database.php`
3. Ce script va importer complètement le fichier `golden_digital_corporate.sql`

### Option 3 : Import manuel via phpMyAdmin

1. Ouvrez phpMyAdmin : `http://localhost/phpmyadmin`
2. Créez une nouvelle base de données nommée `golden_digital_corporate`
3. Sélectionnez cette base de données
4. Allez dans l'onglet "Importer"
5. Sélectionnez le fichier `golden_digital_corporate.sql`
6. Cliquez sur "Exécuter"

## Configuration de la base de données

Les paramètres de connexion sont dans `includes/config.php` :
- **Hôte** : localhost
- **Utilisateur** : root
- **Mot de passe** : (vide)
- **Base de données** : golden_digital_corporate

## Tables créées

Le script créera les tables suivantes :
- `webtv_content` - Contenu de la Web TV
- `tech_services` - Services technologiques
- `academy_courses` - Cours de formation
- `users` - Utilisateurs
- `contacts` - Messages de contact
- `articles` - Articles du blog
- `projects` - Projets
- `startups` - Startups
- `subscribers` - Abonnés

## Après l'import

Une fois la base de données créée, le site devrait fonctionner normalement. Vous pouvez :
1. Retourner à l'accueil : `http://localhost/Golden%20Technology%20Corporate/`
2. Vérifier que la section Web TV s'affiche correctement
3. Ajouter du contenu via l'interface d'administration

## Améliorations apportées

- Gestion d'erreurs améliorée dans `functions.php`
- Scripts de diagnostic et de réparation automatique
- Données d'exemple pour tester le site 