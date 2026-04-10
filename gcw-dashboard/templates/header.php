<?php
/**
 * Header template for GCW Dashboard - DashLite Demo2
 */

// Fallback for standalone loading
if ( ! defined( 'ABSPATH' ) ) {
    if ( ! function_exists( 'wp_head' ) ) { function wp_head() {} }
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
}
?>
<!DOCTYPE html>
<html lang="en" class="js">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Page Title  -->
    <title><?php wp_title(); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <?php if ( ! defined( 'ABSPATH' ) ) : ?>
        <link rel="stylesheet" href="./assets/css/dashlite.css?ver=3.3.0">
        <link id="skin-default" rel="stylesheet" href="./assets/css/theme.css?ver=3.3.0">
        <link rel="stylesheet" href="./assets/css/custom.css?ver=1.0.0">
    <?php endif; ?>
    
    <?php wp_head(); ?>
</head>

<body class="nk-body bg-lighter npc-default has-sidebar ">
    <div class="nk-app-root">
        <!-- main @s -->
        <div class="nk-main ">
            <!-- sidebar @s -->
            <div class="nk-sidebar nk-sidebar-fixed is-light " data-content="sidebarMenu">
                <div class="nk-sidebar-element nk-sidebar-head">
                    <div class="nk-sidebar-brand">
                        <a href="<?php echo home_url('/gcw-dashboard/'); ?>" class="logo-link nk-sidebar-logo">
                            <img class="logo-light logo-img" src="./assets/images/logo-gold-coast-websites.png" alt="logo">
                            <img class="logo-dark logo-img" src="./assets/images/logo-gold-coast-websites.png" alt="logo-dark">
                            <img class="logo-small logo-img logo-img-small" src="./assets/images/logo-gold-coast-websites.png" alt="logo-small">
                        </a>
                    </div>
                </div><!-- .nk-sidebar-element -->
                <div class="nk-sidebar-element">
                    <div class="nk-sidebar-content">
                        <div class="nk-sidebar-menu" data-simplebar>
                            <ul class="nk-menu">
                                <li class="nk-menu-heading">
                                    <h6 class="overline-title text-primary-alt">MENU</h6>
                                </li><!-- .nk-menu-heading -->
                                <li class="nk-menu-item <?php echo (in_array(get_query_var('gcw_page'), ['projects', 'tasks', 'task-detail'])) ? 'active current-page' : ''; ?>">
                                    <a href="<?php echo home_url('/gcw-dashboard/projects'); ?>" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-grid-fill"></em></span>
                                        <span class="nk-menu-text">Projects</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                                <li class="nk-menu-item <?php echo (get_query_var('gcw_page') == 'my-work') ? 'active current-page' : ''; ?>">
                                    <a href="<?php echo home_url('/gcw-dashboard/my-work'); ?>" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-user-circle"></em></span>
                                        <span class="nk-menu-text">My Work</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                                <li class="nk-menu-item <?php echo (get_query_var('gcw_page') == 'activity') ? 'active current-page' : ''; ?>">
                                    <a href="<?php echo home_url('/gcw-dashboard/activity'); ?>" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-activity-round"></em></span>
                                        <span class="nk-menu-text">Activity</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                                <li class="nk-menu-item <?php echo (get_query_var('gcw_page') == 'calendar') ? 'active current-page' : ''; ?>">
                                    <a href="<?php echo home_url('/gcw-dashboard/calendar'); ?>" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-calendar-booking"></em></span>
                                        <span class="nk-menu-text">Calendar</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                                <li class="nk-menu-item <?php echo (in_array(get_query_var('gcw_page'), ['people', 'people-detail'])) ? 'active current-page' : ''; ?>">
                                    <a href="<?php echo home_url('/gcw-dashboard/people'); ?>" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-users"></em></span>
                                        <span class="nk-menu-text">People</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                                <li class="nk-menu-item">
                                    <a href="#" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-trash"></em></span>
                                        <span class="nk-menu-text">Trash</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                                
                                <li class="nk-menu-heading">
                                    <h6 class="overline-title text-primary-alt">SHORTCUTS</h6>
                                </li><!-- .nk-menu-heading -->
                                <li class="nk-menu-item">
                                    <a href="#" class="nk-menu-link">
                                        <span class="nk-menu-icon text-primary"><em class="icon ni ni-plus"></em></span>
                                        <span class="nk-menu-text">Add new</span>
                                    </a>
                                </li><!-- .nk-menu-item -->
                            </ul><!-- .nk-menu -->
                        </div><!-- .nk-sidebar-menu -->

                        <div class="nk-sidebar-footer mt-auto p-3">
                            <ul class="nk-menu">
                                <li class="nk-menu-item">
                                    <a href="#" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-help-fill"></em></span>
                                        <span class="nk-menu-text">Help & Support</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div><!-- .nk-sidebar-content -->
                </div><!-- .nk-sidebar-element -->
            </div>
            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- main header @s -->
                <div class="nk-header nk-header-fixed is-light">
                    <div class="container-fluid">
                        <div class="nk-header-wrap">
                            <div class="nk-menu-trigger d-xl-none ms-n1">
                                <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
                            </div>
                            <div class="nk-header-brand d-xl-none">
                                <a href="<?php echo home_url('/gcw-dashboard/'); ?>" class="logo-link">
                                    <img class="logo-light logo-img" src="./assets/images/logo-gold-coast-websites.png" alt="logo">
                                    <img class="logo-dark logo-img" src="./assets/images/logo-gold-coast-websites.png" alt="logo-dark">
                                </a>
                            </div><!-- .nk-header-brand -->
                            <div class="nk-header-search ms-3 ms-xl-0 dropdown">
                                <em class="icon ni ni-search" data-bs-toggle="dropdown"></em>
                                <input type="text" class="form-control border-transparent form-focus-none" data-bs-toggle="dropdown" placeholder="Search anything">
                                <div class="dropdown-menu dropdown-menu-xl dropdown-menu-start mt-3">
                                    <div class="dropdown-head">
                                        <span class="sub-title nk-dropdown-title">Search Projects</span>
                                        <a href="#">Show / Hide</a>
                                    </div>
                                    <div class="dropdown-body">
                                        <ul class="chat-list">
                                            <li class="chat-item">
                                                <a class="chat-link" href="#">
                                                    <div class="chat-media user-avatar bg-transparent">
                                                        <img src="./assets/images/logo-gold-coast-websites.png" alt="GCW">
                                                    </div>
                                                    <div class="chat-info">
                                                        <div class="chat-from">
                                                            <div class="name text-dark fw-bold">Gold Coast Websites (GCWeb)</div>
                                                        </div>
                                                        <div class="chat-context mt-1">
                                                            <div class="text text-soft fs-13px">
                                                                <span class="text-primary hover-text-primary">View Project</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Note</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Task</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="chat-item">
                                                <a class="chat-link" href="#">
                                                    <div class="chat-media user-avatar bg-transparent border border-light">
                                                        <span class="text-danger fw-bolder fs-12px">BRGC</span>
                                                    </div>
                                                    <div class="chat-info">
                                                        <div class="chat-from">
                                                            <div class="name text-dark fw-bold">Big Red Gold Coast</div>
                                                        </div>
                                                        <div class="chat-context mt-1">
                                                            <div class="text text-soft fs-13px">
                                                                <span class="text-primary hover-text-primary">View Project</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Note</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Task</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="chat-item">
                                                <a class="chat-link" href="#">
                                                    <div class="chat-media user-avatar bg-transparent border border-light">
                                                        <span class="text-info fw-bolder fs-12px">GCSS</span>
                                                    </div>
                                                    <div class="chat-info">
                                                        <div class="chat-from">
                                                            <div class="name text-dark fw-bold">Gold Coast Shade Sails</div>
                                                        </div>
                                                        <div class="chat-context mt-1">
                                                            <div class="text text-soft fs-13px">
                                                                <span class="text-primary hover-text-primary">View Project</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Note</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Task</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="chat-item">
                                                <a class="chat-link" href="#">
                                                    <div class="chat-media user-avatar bg-transparent border border-light">
                                                        <span class="text-warning fw-bolder fs-12px">SGC</span>
                                                    </div>
                                                    <div class="chat-info">
                                                        <div class="chat-from">
                                                            <div class="name text-dark fw-bold">Slingshot Gold Coast</div>
                                                        </div>
                                                        <div class="chat-context mt-1">
                                                            <div class="text text-soft fs-13px">
                                                                <span class="text-primary hover-text-primary">View Project</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Note</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Task</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="chat-item">
                                                <a class="chat-link" href="#">
                                                    <div class="chat-media user-avatar bg-transparent border border-light">
                                                        <span class="text-secondary fw-bolder fs-12px">SD</span>
                                                    </div>
                                                    <div class="chat-info">
                                                        <div class="chat-from">
                                                            <div class="name text-dark fw-bold">Specialist Dentistry</div>
                                                        </div>
                                                        <div class="chat-context mt-1">
                                                            <div class="text text-soft fs-13px">
                                                                <span class="text-primary hover-text-primary">View Project</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Note</span> <span class="mx-1">|</span> 
                                                                <span class="text-primary hover-text-primary">Add Task</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="dropdown-foot center">
                                        <a href="#">View All Results</a>
                                    </div>
                                </div>
                            </div><!-- .nk-header-search -->
                            <div class="nk-header-tools">
                                <ul class="nk-quick-nav">
                                    <li class="dropdown language-dropdown d-none d-sm-block me-n1">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                            <div class="quick-icon border border-light">
                                                <img class="icon" src="./assets/images/flags/english-sq.png" alt="">
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-s1">
                                            <ul class="language-list">
                                                <li>
                                                    <a href="#" class="language-item">
                                                        <img src="./assets/images/flags/english.png" alt="" class="language-flag">
                                                        <span class="language-name">English</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#" class="language-item">
                                                        <img src="./assets/images/flags/spanish.png" alt="" class="language-flag">
                                                        <span class="language-name">Español</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#" class="language-item">
                                                        <img src="./assets/images/flags/french.png" alt="" class="language-flag">
                                                        <span class="language-name">Français</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#" class="language-item">
                                                        <img src="./assets/images/flags/turkey.png" alt="" class="language-flag">
                                                        <span class="language-name">Türkçe</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li><!-- .dropdown -->
                                    <li class="dropdown chats-dropdown hide-mb-xs">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                            <div class="icon-status icon-status-na"><em class="icon ni ni-comments"></em></div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end">
                                            <div class="dropdown-head">
                                                <span class="sub-title nk-dropdown-title">Recent Chats</span>
                                                <a href="#">Setting</a>
                                            </div>
                                            <div class="dropdown-body">
                                                <ul class="chat-list">
                                                    <li class="chat-item">
                                                        <a class="chat-link" href="#">
                                                            <div class="chat-media user-avatar">
                                                                <span>IH</span>
                                                                <span class="status dot dot-lg dot-gray"></span>
                                                            </div>
                                                            <div class="chat-info">
                                                                <div class="chat-from">
                                                                    <div class="name">Iliash Hossain</div>
                                                                    <span class="time">Now</span>
                                                                </div>
                                                                <div class="chat-context">
                                                                    <div class="text">You: Please confrim if you got my last messages.</div>
                                                                    <div class="status delivered">
                                                                        <em class="icon ni ni-check-circle-fill"></em>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li><!-- .chat-item -->
                                                    <li class="chat-item is-unread">
                                                        <a class="chat-link" href="#">
                                                            <div class="chat-media user-avatar bg-pink">
                                                                <span>AB</span>
                                                                <span class="status dot dot-lg dot-success"></span>
                                                            </div>
                                                            <div class="chat-info">
                                                                <div class="chat-from">
                                                                    <div class="name">Abu Bin Ishtiyak</div>
                                                                    <span class="time">4:49 AM</span>
                                                                </div>
                                                                <div class="chat-context">
                                                                    <div class="text">Hi, I am Ishtiyak, can you help me with this problem ?</div>
                                                                    <div class="status unread">
                                                                        <em class="icon ni ni-bullet-fill"></em>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li><!-- .chat-item -->
                                                    <li class="chat-item">
                                                        <a class="chat-link" href="#">
                                                            <div class="chat-media user-avatar">
                                                                <img src="./assets/images/avatar/b-sm.jpg" alt="">
                                                            </div>
                                                            <div class="chat-info">
                                                                <div class="chat-from">
                                                                    <div class="name">George Philips</div>
                                                                    <span class="time">6 Apr</span>
                                                                </div>
                                                                <div class="chat-context">
                                                                    <div class="text">Have you seens the claim from Rose?</div>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li><!-- .chat-item -->
                                                    <li class="chat-item">
                                                        <a class="chat-link" href="#">
                                                            <div class="chat-media user-avatar user-avatar-multiple">
                                                                <div class="user-avatar">
                                                                    <img src="./assets/images/avatar/c-sm.jpg" alt="">
                                                                </div>
                                                                <div class="user-avatar">
                                                                    <span>AB</span>
                                                                </div>
                                                            </div>
                                                            <div class="chat-info">
                                                                <div class="chat-from">
                                                                    <div class="name">Softnio Group</div>
                                                                    <span class="time">27 Mar</span>
                                                                </div>
                                                                <div class="chat-context">
                                                                    <div class="text">You: I just bought a new computer but i am having some problem</div>
                                                                    <div class="status sent">
                                                                        <em class="icon ni ni-check-circle"></em>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li><!-- .chat-item -->
                                                    <li class="chat-item">
                                                        <a class="chat-link" href="#">
                                                            <div class="chat-media user-avatar">
                                                                <img src="./assets/images/avatar/a-sm.jpg" alt="">
                                                                <span class="status dot dot-lg dot-success"></span>
                                                            </div>
                                                            <div class="chat-info">
                                                                <div class="chat-from">
                                                                    <div class="name">Larry Hughes</div>
                                                                    <span class="time">3 Apr</span>
                                                                </div>
                                                                <div class="chat-context">
                                                                    <div class="text">Hi Frank! How is you doing?</div>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li><!-- .chat-item -->
                                                    <li class="chat-item">
                                                        <a class="chat-link" href="#">
                                                            <div class="chat-media user-avatar bg-purple">
                                                                <span>TW</span>
                                                            </div>
                                                            <div class="chat-info">
                                                                <div class="chat-from">
                                                                    <div class="name">Tammy Wilson</div>
                                                                    <span class="time">27 Mar</span>
                                                                </div>
                                                                <div class="chat-context">
                                                                    <div class="text">You: I just bought a new computer but i am having some problem</div>
                                                                    <div class="status sent">
                                                                        <em class="icon ni ni-check-circle"></em>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li><!-- .chat-item -->
                                                </ul><!-- .chat-list -->
                                            </div><!-- .nk-dropdown-body -->
                                            <div class="dropdown-foot center">
                                                <a href="#">View All</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown notification-dropdown">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                            <div class="icon-status icon-status-info"><em class="icon ni ni-bell"></em></div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end">
                                            <div class="dropdown-head">
                                                <span class="sub-title nk-dropdown-title">Notifications</span>
                                                <a href="#">Mark All as Read</a>
                                            </div>
                                            <div class="dropdown-body">
                                                <div class="nk-notification">
                                                    <div class="nk-notification-item dropdown-inner">
                                                        <div class="nk-notification-icon">
                                                            <em class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                        </div>
                                                        <div class="nk-notification-content">
                                                            <div class="nk-notification-text">You have requested to <span>Widthdrawl</span></div>
                                                            <div class="nk-notification-time">2 hrs ago</div>
                                                        </div>
                                                    </div>
                                                    <div class="nk-notification-item dropdown-inner">
                                                        <div class="nk-notification-icon">
                                                            <em class="icon icon-circle bg-success-dim ni ni-curve-down-left"></em>
                                                        </div>
                                                        <div class="nk-notification-content">
                                                            <div class="nk-notification-text">Your <span>Deposit Order</span> is placed</div>
                                                            <div class="nk-notification-time">2 hrs ago</div>
                                                        </div>
                                                    </div>
                                                    <div class="nk-notification-item dropdown-inner">
                                                        <div class="nk-notification-icon">
                                                            <em class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                        </div>
                                                        <div class="nk-notification-content">
                                                            <div class="nk-notification-text">You have requested to <span>Widthdrawl</span></div>
                                                            <div class="nk-notification-time">2 hrs ago</div>
                                                        </div>
                                                    </div>
                                                    <div class="nk-notification-item dropdown-inner">
                                                        <div class="nk-notification-icon">
                                                            <em class="icon icon-circle bg-success-dim ni ni-curve-down-left"></em>
                                                        </div>
                                                        <div class="nk-notification-content">
                                                            <div class="nk-notification-text">Your <span>Deposit Order</span> is placed</div>
                                                            <div class="nk-notification-time">2 hrs ago</div>
                                                        </div>
                                                    </div>
                                                    <div class="nk-notification-item dropdown-inner">
                                                        <div class="nk-notification-icon">
                                                            <em class="icon icon-circle bg-warning-dim ni ni-curve-down-right"></em>
                                                        </div>
                                                        <div class="nk-notification-content">
                                                            <div class="nk-notification-text">You have requested to <span>Widthdrawl</span></div>
                                                            <div class="nk-notification-time">2 hrs ago</div>
                                                        </div>
                                                    </div>
                                                    <div class="nk-notification-item dropdown-inner">
                                                        <div class="nk-notification-icon">
                                                            <em class="icon icon-circle bg-success-dim ni ni-curve-down-left"></em>
                                                        </div>
                                                        <div class="nk-notification-content">
                                                            <div class="nk-notification-text">Your <span>Deposit Order</span> is placed</div>
                                                            <div class="nk-notification-time">2 hrs ago</div>
                                                        </div>
                                                    </div>
                                                </div><!-- .nk-notification -->
                                            </div><!-- .nk-dropdown-body -->
                                            <div class="dropdown-foot center">
                                                <a href="#">View All</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown user-dropdown">
                                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                                            <div class="user-toggle">
                                                <div class="user-avatar sm bg-primary">
                                                    <em class="icon ni ni-user-alt"></em>
                                                </div>
                                                <div class="user-info d-none d-md-block">
                                                    <div class="user-status">Administrator</div>
                                                    <div class="user-name dropdown-indicator">Q Digital Marketing</div>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-end dropdown-menu-s1">
                                            <div class="dropdown-inner user-card-wrap bg-lighter d-none d-md-block">
                                                <div class="user-card">
                                                    <div class="user-avatar bg-primary">
                                                        <span>QM</span>
                                                    </div>
                                                    <div class="user-info">
                                                        <span class="lead-text">Q Digital Marketing</span>
                                                        <span class="sub-text">info@softnio.com</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="dropdown-inner">
                                                <ul class="link-list">
                                                    <li><a href="#"><em class="icon ni ni-user-alt"></em><span>View Profile</span></a></li>
                                                    <li><a href="#"><em class="icon ni ni-setting-alt"></em><span>Account Setting</span></a></li>
                                                    <li><a href="#"><em class="icon ni ni-activity-alt"></em><span>Login Activity</span></a></li>
                                                </ul>
                                            </div>
                                            <div class="dropdown-inner">
                                                <ul class="link-list">
                                                    <li><a href="#"><em class="icon ni ni-signout"></em><span>Sign out</span></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li><!-- .dropdown -->
                                </ul><!-- .nk-quick-nav -->
                            </div><!-- .nk-header-tools -->
                        </div><!-- .nk-header-wrap -->
                    </div><!-- .container-fliud -->
                </div>
                <!-- main header @e -->
