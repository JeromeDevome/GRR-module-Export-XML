# Module Export XML pour GRR

Exporte les réservations en cours et à venir de toutes les ressources dans un fichier XML.

Compatible avec GRR >= 4.6.0

## Installation

1. Télécharger le ZIP
2. Dans l'administration de GRR, importer le fichier ZIP
3. Cliquer sur « Installer », puis sur « Activer »

## Utilisation

- Le fichier est généré dans le dossier `export/` de GRR à chaque affichage d'un planning de domaine (adresse contenant `area=`).
- Une réservation créée, modifiée ou supprimée est donc prise en compte au prochain affichage d'un planning.
- Le lien du fichier est affiché aux administrateurs généraux, en bas de la page de modification d'une ressource. Il est le même pour toutes les ressources.

**Attention :** toute personne qui possède ce lien peut lire les réservations (noms, descriptions) sans se connecter. Ne le diffusez qu'aux personnes concernées.

## Format du fichier

```xml
<?xml version="1.0" encoding="UTF-8" ?>
<RESERVATIONS>
  <versionModule>1.0</versionModule>
  <RESERVATION>
    <groupe>identifiant du bénéficiaire</groupe>
    <ressource>Salle 1</ressource>
    <description>Réunion</description>
    <nom>Dupont</nom>
    <prenom>Camille</prenom>
    <arrivee>15/01/2027 08:00</arrivee>
    <depart>15/01/2027 09:00</depart>
  </RESERVATION>
</RESERVATIONS>
```

## Changelog

### 1.1.0

- Correction : le fichier XML est maintenant valide. `<versionModule>` est placé à l'intérieur de `<RESERVATIONS>`, et les caractères spéciaux (`&`, `<`, `>`) sont échappés.
- Retour du lien du fichier dans la page de modification d'une ressource, avec la bonne adresse, pour les administrateurs généraux uniquement.
- Correction : plus d'avertissement PHP si le bénéficiaire ou la ressource d'une réservation a été supprimé.
- Sécurité : aucun export si le jeton privé de GRR est vide, car le nom du fichier serait devinable.
- Sécurité : contrôle du paramètre `room`, blocage de l'appel direct de `controleur.php` et protection des valeurs enregistrées à l'installation.

### 1.0.1

- Sécurité : le nom du fichier contient une clé non devinable. **L'adresse du fichier change par rapport à la 1.0.0.**
- Sécurité : requêtes SQL préparées et contrôle du paramètre `area`.
- Le dossier `export/` est créé s'il n'existe pas, et les erreurs sont inscrites dans le journal PHP.
- Suppression du lien affiché dans la page de modification d'une ressource, dont l'adresse était incorrecte.

### 1.0.0

- Première version.
