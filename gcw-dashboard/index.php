<?php
/**
 * GCW Dashboard - Standalone Entry Point
 */

// If we are outside of WordPress, define fallbacks for standard functions
if ( ! defined( 'ABSPATH' ) ) {
    if ( ! function_exists( 'wp_head' ) ) { function wp_head() {} }
    if ( ! function_exists( 'wp_footer' ) ) { function wp_footer() {} }
    if ( ! function_exists( 'wp_title' ) ) { function wp_title() { echo 'GCW Dashboard'; } }
    if ( ! function_exists( 'home_url' ) ) { 
        function home_url( $path = '' ) { 
            $path = str_replace('/gcw-dashboard/', '', $path);
            $path = trim($path, '/');
            return './index.php' . ( $path ? '?page=' . $path : '' );
        } 
    }
    if ( ! function_exists( 'get_query_var' ) ) { 
        function get_query_var( $var ) { 
            if ($var == 'gcw_page') {
                return isset($_GET['page']) ? $_GET['page'] : 'projects';
            }
            return '';
        } 
    }
    if ( ! function_exists( 'plugin_dir_url' ) ) { 
        function plugin_dir_url( $dir ) { 
            return './'; 
        } 
    }

    // Routing
    $page = isset($_GET['page']) ? $_GET['page'] : 'projects';
    $template_file = 'templates/page-' . $page . '.php';

    if (!file_exists($template_file)) {
        switch ($page) {
            case 'tasks':
                include 'templates/page-tasks.php';
                break;
            case 'task-detail':
                include 'templates/page-task-detail.php';
                break;
            case 'activity':
                include 'templates/page-activity.php';
                break;
            case 'people':
                include 'templates/page-people.php';
                break;
            case 'people-detail':
                include 'templates/page-people-detail.php';
                break;
            case 'my-work':
                include 'templates/page-my-work.php';
                break;
            case 'calendar':
                include 'templates/page-calendar.php';
                break;
            case 'new-project':
                include 'templates/page-new-project.php';
                break;
            default:
                $template_file = 'templates/page-projects.php';
                include $template_file;
        }
    } else {
        include $template_file;
    }
} else {
    // Already handled by WordPress plugin system
}
?>
