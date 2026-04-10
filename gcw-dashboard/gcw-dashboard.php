<?php
/**
 * Plugin Name: GCW Dashboard
 * Description: A powerful dashboard for managing projects and tasks using DashLite demo2.
 * Version: 1.0.0
 * Author: Antigravity
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class GCW_Dashboard {

    private static $instance = null;

    public static function get_instance() {
        if ( null == self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'init', array( $this, 'register_routes' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_filter( 'template_include', array( $this, 'load_dashboard_template' ) );
        
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }

    public function activate() {
        $this->register_routes();
        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }

    public function enqueue_assets() {
        if ( $this->is_dashboard_page() ) {
            $assets_url = plugin_dir_url( __FILE__ ) . 'assets/';
            wp_enqueue_style( 'dashlite-style', $assets_url . 'css/dashlite.css', array(), '3.3.0' );
            wp_enqueue_style( 'dashlite-theme', $assets_url . 'css/theme.css', array( 'dashlite-style' ), '3.3.0' );
            wp_enqueue_style( 'gcw-custom-style', $assets_url . 'css/custom.css', array( 'dashlite-theme' ), '1.0.0' );

            wp_enqueue_script( 'bundle-js', $assets_url . 'js/bundle.js', array( 'jquery' ), '3.3.0', true );
            wp_enqueue_script( 'scripts-js', $assets_url . 'js/scripts.js', array( 'bundle-js' ), '3.3.0', true );

            if ( get_query_var( 'gcw_page' ) == 'tables' ) {
                wp_enqueue_script( 'nk-datatable-btns', $assets_url . 'js/libs/datatable-btns.js', array( 'bundle-js' ), '3.3.0', true );
            }
        }
    }

    public function register_routes() {
        add_rewrite_rule( '^gcw-dashboard/([^/]*)/?', 'index.php?gcw_page=$matches[1]', 'top' );
        add_rewrite_tag( '%gcw_page%', '([^&]+)' );
    }

    private function is_dashboard_page() {
        global $wp_query;
        return isset( $wp_query->query_vars['gcw_page'] ) || is_page( 'gcw-dashboard' );
    }

    public function load_dashboard_template( $template ) {
        global $wp_query;
        $page = get_query_var( 'gcw_page' );

        if ( ! $page && is_page( 'gcw-dashboard' ) ) {
            $page = 'projects';
        }

        if ( $page ) {
            $dashboard_template = plugin_dir_path( __FILE__ ) . 'templates/page-' . $page . '.php';
            if ( file_exists( $dashboard_template ) ) {
                return $dashboard_template;
            } else {
                // If the specific page template doesn't exist, use the "projects" as default or 404
                $default_template = plugin_dir_path( __FILE__ ) . 'templates/page-projects.php';
                if ( file_exists( $default_template ) ) {
                     return $default_template;
                }
            }
        }

        return $template;
    }
}

GCW_Dashboard::get_instance();
