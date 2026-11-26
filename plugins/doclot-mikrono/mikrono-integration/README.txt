Mikrono Integration 1.1.0 — DOCLOT.BE

Installation : Extensions > Ajouter > Téléverser le ZIP > Activer.
Configuration : Réglages > Mikrono > renseigner asso_id (vide par défaut).
Affichage : insérer [mikrono_agenda] dans le contenu de la page (Gutenberg ou WPBakery Text Block).

Les 3 CSS, 2 JavaScript et asso_id sont injectés via wp_head dans l'ordre exact du fournisseur, uniquement sur les pages dont le contenu enregistré contient le shortcode.
Le thème doit appeler wp_head(). Si le shortcode est ajouté par un modèle dynamique, un widget ou un champ personnalisé plutôt que dans le contenu de la page, la détection automatique peut ne pas fonctionner.
Le domaine doit être autorisé par Mikrono. L'autorisation CORS reste à vérifier côté fournisseur.
Après mise à jour : vider les caches et vérifier le code source de la page, puis tester la réservation de bout en bout.
Attention : les ressources externes peuvent nécessiter une vérification RGPD/cookies.
