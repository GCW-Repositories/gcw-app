<?php
/**
 * Footer template for GCW Dashboard - DashLite Demo2
 */
?>
                <!-- footer @s -->
                <div class="nk-footer">
                    <div class="container-fluid">
                        <div class="nk-footer-wrap">
                            <div class="nk-footer-copyright"> &copy; 2024 GCW Dashboard.
                            </div>
                            <div class="nk-footer-links">
                                <ul class="nav nav-sm">
                                    <li class="nav-item"><a class="nav-link" href="#">Terms</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#">Privacy</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#">Help</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->
        </div>
        <!-- main @e -->
    </div>
    <!-- app-root @e -->
    <?php
    if ( ! function_exists( 'wp_footer' ) ) { function wp_footer() {} }
    wp_footer(); 
    ?>
    <!-- JavaScript -->
    <?php if ( ! defined( 'ABSPATH' ) ) : ?>
        <script src="./assets/js/bundle.js?ver=3.3.0"></script>
        <script src="./assets/js/scripts.js?ver=3.3.0"></script>
        <?php if ( get_query_var( 'gcw_page' ) == 'tables' ): ?>
            <script src="./assets/js/libs/datatable-btns.js?ver=3.3.0"></script>
        <?php endif; ?>
    <?php endif; ?>
</body>

</html>
