# Déploiement d’EcoRide sur Railway

Application : https://ecoride-production-cff6.up.railway.app/

## Architecture

- Application Symfony (PHP 8.4), construite par Railpack à partir du dépôt GitHub
- Base PostgreSQL (données de l’application)
- Base MongoDB (journal d’activité)
- Services externes : OpenRouteService (api.heigit.org) et un serveur d’e-mails

## Prérequis

- Comptes Railway et GitHub
- Jeton GitHub valide pour Composer
- Clé OpenRouteService
- Accès à un serveur SMTP

## Étapes

1. Créer un projet Railway et connecter le dépôt `RailanC/EcoRide`.
2. Ajouter les services PostgreSQL et MongoDB.
3. Définir les variables d’environnement du service de l’application.
4. Lancer le déploiement et contrôler les journaux de build.
5. Appliquer les migrations :
   `php bin/console doctrine:migrations:migrate --no-interaction`
6. Générer le domaine public et le renseigner dans `DEFAULT_URI`.

## Variables d’environnement

Les valeurs sont définies dans Railway et ne sont jamais versionnées.

| Variable | Rôle |
|---|---|
| APP_ENV | Environnement (`prod`) |
| APP_DEBUG | Débogage, désactivé en production (`0`) |
| APP_SECRET | Secret de l’application |
| DEFAULT_URI | Adresse publique de l’application |
| DATABASE_URL | Connexion PostgreSQL |
| APP_MONGO_URL | Connexion MongoDB |
| MAILER_DSN | Connexion au serveur d’e-mails |
| MAILER_FROM_ADDRESS | Adresse de l’expéditeur |
| MAILER_FROM_NAME | Nom de l’expéditeur |
| MESSENGER_TRANSPORT_DSN | File d’attente des messages |
| OPENROUTESERVICE_API_KEY | Calcul des itinéraires |
| COMPOSER_AUTH | Authentification GitHub de Composer |
| COMPOSER_ALLOW_SUPERUSER | Exécution de Composer pendant le build |
| RAILPACK_PHP_ROOT_DIR | Dossier public servi par le serveur web |

## Traitement des e-mails

Les e-mails envoyés en asynchrone sont traités par un worker :
`php bin/console messenger:consume async -vv`

## Vérifications après déploiement

- La page d’accueil s’affiche sans être connecté.
- L’inscription envoie l’e-mail de vérification.
- L’itinéraire et le fond de carte s’affichent.
- Une réservation débite les crédits et retire une place.
- La réservation apparaît dans le journal de l’administrateur.

## En cas de problème

| Symptôme | À vérifier |
|---|---|
| Échec à l’installation des dépendances | Jeton dans `COMPOSER_AUTH` |
| Itinéraire indisponible | Clé OpenRouteService et adresse de l’API |
| Journal indisponible | `APP_MONGO_URL` et service MongoDB |
| E-mails non reçus | `MAILER_DSN` et worker |