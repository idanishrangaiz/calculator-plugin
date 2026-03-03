<?php
/**
 * Plugin Name: Calculator Plugin
 * Description: Collection of professional business calculators for workforce management.
 * Version: 1.0.0
 * Author: Danish Rangaiz
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: calculator-plugin
 * Requires at least: 5.0
 * Requires PHP: 7.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'CP_VERSION', '1.0.0' );
define( 'CP_PLUGIN_FILE', __FILE__ );
define( 'CP_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'CP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CP_INCLUDES_PATH', CP_PLUGIN_PATH . 'includes/' );
define( 'CP_ASSETS_URL', CP_PLUGIN_URL . 'assets/' );

/**
 * Main Calculator Plugin Class
 */
final class Calculator_Plugin {
    
    /**
     * Single instance
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->load_files();
        $this->init_hooks();
    }
    
    /**
     * Load calculator files from includes directory
     */
    private function load_files() {
        // Get all PHP files from includes directory
        $files = glob( CP_INCLUDES_PATH . '*.php' );
        
        if ( ! empty( $files ) ) {
            foreach ( $files as $file ) {
                if ( file_exists( $file ) ) {
                    require_once $file;
                }
            }
        }
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        register_activation_hook( CP_PLUGIN_FILE, array( $this, 'activate' ) );
        register_deactivation_hook( CP_PLUGIN_FILE, array( $this, 'deactivate' ) );
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Create directories if needed
        $dirs = array(
            CP_INCLUDES_PATH,
            CP_PLUGIN_PATH . 'assets/css',
            CP_PLUGIN_PATH . 'assets/js',
            CP_PLUGIN_PATH . 'assets/images'
        );
        
        foreach ( $dirs as $dir ) {
            if ( ! file_exists( $dir ) ) {
                wp_mkdir_p( $dir );
            }
        }
        
        flush_rewrite_rules();
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
}

/**
 * Initialize plugin
 */
function calculator_plugin() {
    return Calculator_Plugin::instance();
}

// Fire it up!
calculator_plugin();