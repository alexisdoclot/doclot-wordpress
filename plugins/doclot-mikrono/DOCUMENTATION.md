# Documentation technique et utilisateur — Mikrono Integration

**Éditeur :** DOCLOT.BE  
**Version documentée :** 1.1.0  
**Plateforme :** WordPress  
**État :** code source examiné ; fonctionnement réel à confirmer sur le site cible.

## 1. Objet

Le plugin **Mikrono Integration** affiche le module d'agenda Mikrono dans une page WordPress via le shortcode `[mikrono_agenda]`. Il charge les ressources CSS et JavaScript du fournisseur dans l'en-tête HTML des pages concernées et transmet l'identifiant de cabinet `asso_id`.

Le plugin ne stocke pas les rendez-vous dans WordPress : la prise de rendez-vous dépend du service externe Mikrono.

## 2. Fichiers et emplacement

Dans ce dépôt :

```text
plugins/doclot-mikrono/
├── README.md
├── CHANGELOG.md
├── DOCUMENTATION.md
└── mikrono-integration/
    ├── mikrono-integration.php
    └── README.txt
```

Le répertoire **à compresser pour l'installation** est `mikrono-integration/`, et non son dossier parent `doclot-mikrono/`.

## 3. Prérequis

- Un site WordPress avec droits administrateur.
- Un identifiant de cabinet `asso_id` communiqué par Mikrono.
- Le domaine du site autorisé par Mikrono ; confirmer cette autorisation auprès du fournisseur.
- Un thème WordPress qui appelle `wp_head()`.
- Une connexion fonctionnelle aux ressources externes de `backup.mikrono.com`.
- Une sauvegarde du site avant toute installation ou mise à jour.

Aucune version minimale de PHP ou WordPress n'est déclarée dans le fichier source ; **la compatibilité doit être vérifiée sur l'environnement cible**.

## 4. Installation

1. Préparer une archive ZIP contenant directement le dossier `mikrono-integration/`.
2. Dans WordPress : **Extensions → Ajouter une extension → Téléverser une extension**.
3. Choisir l'archive ZIP, puis cliquer sur **Installer** et **Activer**.
4. Ouvrir **Réglages → Mikrono**.
5. Saisir l'identifiant `asso_id` fourni par Mikrono, puis enregistrer.
6. Ajouter `[mikrono_agenda]` dans le contenu enregistré d'une page (bloc shortcode Gutenberg ou élément texte WPBakery).
7. Publier et tester en navigation privée.

L'identifiant est **vide par défaut** : le module ne s'affiche pas tant qu'il n'est pas renseigné.

## 5. Utilisation

Le shortcode à placer dans la page est :

```text
[mikrono_agenda]
```

Il génère un conteneur HTML `<div id="mikrono"></div>` dans lequel le code du fournisseur peut afficher son agenda.

Une seule instance est rendue par chargement de page. Les occurrences supplémentaires sont ignorées.

Si l'identifiant est absent, un administrateur voit un message de configuration ; un visiteur ne voit pas l'agenda.

## 6. Fonctionnement technique

- **Option WordPress :** `doclot_mikrono_asso_id`.
- **Page de réglages :** `Réglages → Mikrono` (capacité `manage_options`).
- **Shortcode :** `mikrono_agenda`.
- **Hook d'injection :** `wp_head`, priorité 5.
- **Détection :** uniquement sur les pages/articles singuliers dont `post_content` contient le shortcode.
- **Validation de l'identifiant :** caractères alphanumériques, tiret et soulignement.
- **Scripts :** chargés dans l'ordre fourni, sans `async` ni `defer`.

Les ressources chargées sont :
1. `https://backup.mikrono.com/gxt/css/fontawesome.css`
2. `https://backup.mikrono.com/css/style-responsive.css`
3. `https://backup.mikrono.com/gxt/css/customerMikrono.css`
4. `https://backup.mikrono.com/myagenda/myagenda.nocache.js`
5. `https://backup.mikrono.com/js/lz-string.min.js`

Le plugin déclare ensuite la variable JavaScript globale `asso_id`.

**Limite connue :** si le shortcode est généré dynamiquement par un modèle, un widget ou un champ personnalisé sans apparaître dans `post_content`, les ressources peuvent ne pas être injectées dans le `<head>`.

## 7. Tests de validation

Après installation ou mise à jour :

- Vérifier que le plugin est actif et que l'identifiant est enregistré.
- Vérifier que le shortcode est présent dans le contenu de la page.
- Afficher le code source HTML et rechercher `Mikrono Integration`, `asso_id` et les cinq ressources.
- Contrôler les erreurs de la console et de l'onglet Réseau du navigateur.
- Confirmer auprès de Mikrono que le domaine est autorisé si un blocage apparaît.
- Vider les caches WordPress, serveur et CDN, puis retester.
- Vérifier **de bout en bout** une réservation de test, avec le cabinet et le fournisseur, avant mise en production.
- Vérifier l'affichage sur mobile et sur ordinateur.

Ces étapes constituent une procédure de recette ; **elles ne sont pas une confirmation de tests déjà réalisés**.

## 8. Dépannage

| Symptôme | Vérifications |
|---|---|
| Rien ne s'affiche | Identifiant renseigné, shortcode présent, plugin actif |
| Ressources absentes du HTML | `wp_head()`, shortcode réellement présent dans `post_content`, cache |
| Agenda vide ou erreur réseau | Autorisation du domaine, disponibilité du service Mikrono, console navigateur |
| Conflit visuel | CSS du thème, CSS de Mikrono, affichage mobile |
| Plusieurs shortcodes | Le plugin ne rend volontairement qu'une instance par page |

## 9. Sécurité et confidentialité

- Les réglages sont réservés aux administrateurs.
- L'identifiant est validé avant enregistrement et avant injection.
- Les ressources sont hébergées par un service tiers. Vérifier les implications de confidentialité, la politique de cookies et les éventuels transferts de données avec le fournisseur et le responsable RGPD du site.
- Ne pas ajouter de secrets, de données patients ou d'identifiants personnels au dépôt GitHub.
- Le dépôt est privé, mais cela ne remplace pas la gestion des accès et des secrets.

## 10. Versions et mises à jour

**Version 1.1.0** : version présente dans l'archive source fournie. Lors de l'intégration GitHub, un en-tête `Update URI` spécifique au dépôt a été ajouté pour éviter les collisions avec des plugins homonymes. **Cet en-tête n'installe pas de système de mise à jour automatique.**

Pour mettre à jour manuellement : sauvegarder, préparer le ZIP depuis `mikrono-integration/`, remplacer l'extension dans WordPress, vider les caches et refaire la recette.

Le plugin est distribué sous licence **GPL-2.0-or-later** selon son en-tête PHP.

## 11. Retour arrière

En cas de problème, désactiver **Mikrono Integration** dans **Extensions**. Si l'administration est inaccessible, renommer temporairement le dossier `wp-content/plugins/mikrono-integration/` via SFTP/FTP. Restaurer la version précédente depuis une sauvegarde validée si nécessaire.

## 12. Maintenance

**Responsable du développement :** DOCLOT.BE.  
**Dépendance externe :** Mikrono, pour les scripts, le fonctionnement de l'agenda et l'autorisation du domaine.

Avant chaque nouvelle version : mettre à jour le numéro de version, `CHANGELOG.md`, cette documentation, puis tester sur un environnement de préproduction.
