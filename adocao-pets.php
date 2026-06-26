<?php
/**
 * Plugin Name: Adoção de Pets
 * Plugin URI:  https://github.com/adocaopets/adocao-pets
 * Description: Gerencie e divulgue animais disponíveis para adoção de forma moderna, responsiva e intuitiva.
 * Version:     1.0.0
 * Author:      Adoção de Pets
 * Author URI:  https://github.com/adocaopets
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: adocao-pets
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'ADOCAO_PETS_VERSION', '1.0.0' );
define( 'ADOCAO_PETS_PATH', plugin_dir_path( __FILE__ ) );
define( 'ADOCAO_PETS_URL', plugin_dir_url( __FILE__ ) );
define( 'ADOCAO_PETS_PT_SLUG', 'pet' );

require_once ADOCAO_PETS_PATH . 'includes/class-cpt.php';
require_once ADOCAO_PETS_PATH . 'includes/class-meta-boxes.php';
require_once ADOCAO_PETS_PATH . 'includes/class-admin.php';
require_once ADOCAO_PETS_PATH . 'includes/class-settings.php';
require_once ADOCAO_PETS_PATH . 'includes/class-assets.php';
require_once ADOCAO_PETS_PATH . 'includes/class-shortcode.php';
require_once ADOCAO_PETS_PATH . 'includes/class-single.php';
require_once ADOCAO_PETS_PATH . 'includes/class-ajax.php';

class AdocaoPets {

    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
        add_action( 'init', array( $this, 'init' ) );
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'adocao-pets', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }

    public function init() {
        AdocaoPets_CPT::init();
        AdocaoPets_Meta_Boxes::init();
        AdocaoPets_Admin::init();
        AdocaoPets_Settings::init();
        AdocaoPets_Assets::init();
        AdocaoPets_Shortcode::init();
        AdocaoPets_Single::init();
        AdocaoPets_Ajax::init();
    }

    public function activate() {
        AdocaoPets_CPT::register_post_type();
        AdocaoPets_CPT::register_taxonomies();
        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }
}

function adocao_pets() {
    return AdocaoPets::get_instance();
}

adocao_pets();
