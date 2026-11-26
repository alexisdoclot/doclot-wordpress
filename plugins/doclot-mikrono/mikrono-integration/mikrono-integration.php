<?php
/**
 * Plugin Name: Mikrono Integration
 * Description: Agenda Mikrono via [mikrono_agenda], ressources dans le head.
 * Version: 1.1.0
 * Author: DOCLOT.BE
 * License: GPL-2.0-or-later
 * Text Domain: mikrono-integration
 * Update URI: https://github.com/alexisdoclot/doclot-wordpress/tree/main/plugins/doclot-mikrono
 */
if (!defined('ABSPATH')) { exit; }
final class Doclot_Mikrono_Integration {
    const OPTION = 'doclot_mikrono_asso_id';
    private static $rendered = false;
    public static function init() {
        add_action('admin_init', array(__CLASS__, 'settings'));
        add_action('admin_menu', array(__CLASS__, 'menu'));
        add_shortcode('mikrono_agenda', array(__CLASS__, 'shortcode'));
        add_action('wp_head', array(__CLASS__, 'head'), 5);
    }
    public static function settings() {
        register_setting('doclot_mikrono', self::OPTION, array('type'=>'string', 'sanitize_callback'=>array(__CLASS__, 'sanitize_id'), 'default'=>''));
    }
    public static function sanitize_id($value) {
        $value = trim((string) $value);
        if ($value !== '' && !preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
            add_settings_error(self::OPTION, 'invalid', 'Identifiant Mikrono invalide.');
            return get_option(self::OPTION, '');
        }
        return $value;
    }
    public static function menu() {
        add_options_page('Mikrono Integration', 'Mikrono', 'manage_options', 'doclot-mikrono', array(__CLASS__, 'settings_page'));
    }
    public static function settings_page() {
        if (!current_user_can('manage_options')) { return; }
        ?>
        <div class="wrap"><h1>Mikrono Integration</h1>
        <p>Renseignez l’identifiant fourni par Mikrono. Le domaine doit être autorisé par leur équipe.</p>
        <form method="post" action="options.php">
        <?php settings_fields('doclot_mikrono'); ?>
        <table class="form-table"><tr><th scope="row"><label for="doclot_mikrono_asso_id">Identifiant du cabinet (asso_id)</label></th>
        <td><input class="regular-text" type="text" id="doclot_mikrono_asso_id" name="<?php echo esc_attr(self::OPTION); ?>" value="<?php echo esc_attr(get_option(self::OPTION, '')); ?>" placeholder="Identifiant Mikrono"></td></tr></table>
        <?php submit_button(); ?></form>
        <p>Insérez <code>[mikrono_agenda]</code> dans une page Gutenberg ou dans un élément texte WPBakery.</p>
        <p>Les ressources sont ajoutées dans <code>&lt;head&gt;</code> uniquement lorsque le shortcode figure dans le contenu enregistré de la page.</p></div>
        <?php
    }
    private static function enabled_on_page() {
        if (!is_singular()) { return false; }
        $post = get_queried_object();
        if (!($post instanceof WP_Post)) { return false; }
        // WPBakery conserve habituellement les shortcodes dans post_content.
        return has_shortcode($post->post_content, 'mikrono_agenda');
    }
    public static function head() {
        if (!self::enabled_on_page()) { return; }
        $id = get_option(self::OPTION, '');
        if (!$id || !preg_match('/^[a-zA-Z0-9_-]+$/', $id)) { return; }
        // Respecte l'ordre exact du fournisseur, sans defer/async.
        ?>
<!-- Mikrono Integration -->
<link href="https://backup.mikrono.com/gxt/css/fontawesome.css" rel="stylesheet">
<link type="text/css" rel="stylesheet" href="https://backup.mikrono.com/css/style-responsive.css">
<link id="customerMikrono" type="text/css" rel="stylesheet" href="https://backup.mikrono.com/gxt/css/customerMikrono.css">
<script type="text/javascript" src="https://backup.mikrono.com/myagenda/myagenda.nocache.js"></script>
<script type="text/javascript" src="https://backup.mikrono.com/js/lz-string.min.js"></script>
<script type="text/javascript">var asso_id = <?php echo wp_json_encode($id); ?>;</script>
<!-- /Mikrono Integration -->
        <?php
    }
    public static function shortcode() {
        if (self::$rendered) { return '<!-- Mikrono : une seule instance par page. -->'; }
        self::$rendered = true;
        $id = get_option(self::OPTION, '');
        if (!$id || !preg_match('/^[a-zA-Z0-9_-]+$/', $id)) {
            return current_user_can('manage_options') ? '<p>Configurez l’identifiant dans Réglages → Mikrono.</p>' : '';
        }
        return '<div id="mikrono"></div>';
    }
}
Doclot_Mikrono_Integration::init();
