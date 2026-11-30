# Clinique — Dossier patient partagé

Petit MVP Laravel pour gérer des fiches patient et leur historique de consultations. Plusieurs comptes du personnel peuvent consulter les mêmes fiches. Chaque consultation enregistre l’auteur et la date automatiquement. Une correction ajoute une nouvelle version avec son motif, son auteur et son horodatage ; elle ne remplace pas la note d’origine.

## Démarrer en local

Prérequis : PHP 8.3 ou plus récent, Composer, Node.js et npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Ouvrir `http://127.0.0.1:8000`.

## Comptes de démonstration

- `dr.ndiaye@hopital.test` — `demo1234!`
- `dr.ba@hopital.test` — `demo1234!`

Les fiches de démonstration sont entièrement fictives. Le seeder peut être relancé sans dupliquer ces comptes ou les consultations de démonstration.

## Ajouter un compte médecin

La création publique de comptes est désactivée. Pour ajouter un utilisateur de démonstration en local :

```bash
php artisan tinker
```

Puis dans Tinker :

```php
App\Models\User::create([
    'name' => 'Dr Prénom Nom',
    'email' => 'medecin@hopital.test',
    'role' => 'doctor',
    'password' => 'mot-de-passe-local',
]);
```

Laravel chiffre le mot de passe grâce au cast du modèle `User`.

## Fonctions incluses

- Recherche de patients par nom ou numéro de dossier ; création d’une fiche avec nom, prénom, date de naissance et coordonnées.
- Ajout de consultations avec observations et prescription ; l’utilisateur connecté devient l’auteur.
- Historique chronologique partagé entre les comptes.
- Corrections versionnées : le texte initial, chaque version corrigée, le motif, l’auteur et la date restent consultables.
- Connexion individuelle ; les pages de dossiers sont réservées aux utilisateurs connectés.

## Périmètre

C’est un prototype de départ, pas un système prêt pour des dossiers médicaux réels. Avant tout usage clinique, il faut notamment définir et appliquer les rôles et autorisations de l’hôpital, fermer les accès de démonstration, renforcer l’audit des consultations, configurer sauvegardes et chiffrement, et faire valider les obligations locales de protection des données de santé.
