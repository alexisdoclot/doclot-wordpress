# Redirection — by DOCLOT.BE

Version 1.0.1

Redirection automatique des pages publiques vers une URL HTTP(S), après un délai configurable de 0 à 86400 secondes. Les administrateurs connectés sont exclus.

## Installation
Compresser le dossier doclot-redirection en ZIP, puis téléverser dans Extensions > Ajouter une extension. Activer et ouvrir Réglages > Redirection. Saisir l’URL et le délai, activer et enregistrer. Tester en navigation privée après purge du cache.

## Limites
JavaScript et le hook wp_footer sont nécessaires. Éviter les boucles de redirection. Aucun test fonctionnel WordPress automatisé n’est fourni.
