<?php
/**
 * Plugin Name: Redirection
 * Description: Redirige automatiquement les visiteurs vers une URL configurable après un délai défini en secondes.
 * Version: 1.0.1
 * Update URI: https://github.com/alexisdoclot/doclot-wordpress
 * Author: DOCLOT.BE
 * Author URI: https://doclot.be
 * Text Domain: doclot-redirection
 */

if (!defined('ABSPATH')) { exit; }

final class DOCLOT_Redirection {
    const OPTION = 'doclot_redirection_options';

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'menu'));
        add_action('admin_init', array(__CLASS__, 'settings'));
        add_action('wp_footer', array(__CLASS__, 'output_script'), 100);
    }

    public static function defaults() {
        return array('enabled' => 0, 'delay' => 5, 'url' => '');
    }

    public static function options() {
        return wp_parse_args(get_option(self::OPTION, array()), self::defaults());
    }

    public static function menu() {
        add_options_page('Redirection — DOCLOT.BE', 'Redirection', 'manage_options', 'doclot-redirection', array(__CLASS__, 'page'));
    }

    public static function settings() {
        register_setting('doclot_redirection_group', self::OPTION, array('sanitize_callback' => array(__CLASS__, 'sanitize'), 'default' => self::defaults()));
        add_settings_section('doclot_redirection_main', 'Paramètres de redirection', function () {
            echo '<p>Configurez une redirection automatique pour les pages publiques du site. Les administrateurs connectés ne sont pas redirigés.</p>';
        }, 'doclot-redirection');
        add_settings_field('enabled', 'Activer', array(__CLASS__, 'enabled_field'), 'doclot-redirection', 'doclot_redirection_main');
        add_settings_field('delay', 'Délai (secondes)', array(__CLASS__, 'delay_field'), 'doclot-redirection', 'doclot_redirection_main');
        add_settings_field('url', 'URL de destination', array(__CLASS__, 'url_field'), 'doclot-redirection', 'doclot_redirection_main');
    }

    public static function sanitize($input) {
        $input = is_array($input) ? $input : array();
        $enabled = !empty($input['enabled']) ? 1 : 0;
        $delay = isset($input['delay']) ? max(0, min(86400, absint($input['delay']))) : 5;
        $url = isset($input['url']) ? esc_url_raw(trim((string) $input['url']), array('http', 'https')) : '';
        if ($enabled && (!$url || !wp_http_validate_url($url))) {
            add_settings_error(self::OPTION, 'invalid_url', 'Veuillez saisir une URL HTTP ou HTTPS valide avant d’activer la redirection.', 'error');
            $enabled = 0;
        }
        return array('enabled' => $enabled, 'delay' => $delay, 'url' => $url);
    }

    public static function enabled_field() {
        $o = self::options();
        printf('<label><input type="checkbox" name="%s[enabled]" value="1" %s> Activer la redirection</label>', esc_attr(self::OPTION), checked(1, $o['enabled'], false));
    }

    public static function delay_field() {
        $o = self::options();
        printf('<input type="number" min="0" max="86400" step="1" class="small-text" name="%s[delay]" value="%d"> <p class="description">0 = redirection immédiate. Maximum : 86 400 secondes (24 heures).</p>', esc_attr(self::OPTION), absint($o['delay']));
    }

    public static function url_field() {
        $o = self::options();
        printf('<input type="url" class="regular-text" required="required" placeholder="https://exemple.be/" name="%s[url]" value="%s"><p class="description">Adresse complète commençant par https:// ou http://.</p>', esc_attr(self::OPTION), esc_attr($o['url']));
    }

    public static function page() {
        if (!current_user_can('manage_options')) { return; }
        echo '<div class="wrap"><h1>Redirection <small style="font-size:14px;font-weight:normal">by DOCLOT.BE</small></h1>';
        settings_errors(self::OPTION);
        echo '<form action="options.php" method="post">';
        settings_fields('doclot_redirection_group');
        do_settings_sections('doclot-redirection');
        submit_button('Enregistrer les paramètres');
        echo '</form><p><strong>Important :</strong> la redirection s’applique à toutes les pages publiques, sauf pour les administrateurs connectés. Pour tester, utilisez une fenêtre de navigation privée.</p></div>';
    }

    public static function output_script() {
        if (is_admin() || is_preview() || (is_user_logged_in() && current_user_can('manage_options'))) { return; }
        $o = self::options();
        if (empty($o['enabled']) || empty($o['url']) || !wp_http_validate_url($o['url'])) { return; }
        $destination = $o['url'];
        $current_host = isset($_SERVER['HTTP_HOST']) ? strtolower(sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST']))) : '';
        $current_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '/';
        $current_url = (is_ssl() ? 'https://' : 'http://') . $current_host . $current_uri;
        if (untrailingslashit($current_url) === untrailingslashit($destination)) { return; }
        $milliseconds = absint($o['delay']) * 1000;
        echo '<script id="doclot-redirection">';
        echo 'window.setTimeout(function(){window.location.replace(' . wp_json_encode($destination, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ');},' . (int) $milliseconds . ');';
        echo '</script>' . "\n";
    }
}
DOCLOT_Redirection::init();
