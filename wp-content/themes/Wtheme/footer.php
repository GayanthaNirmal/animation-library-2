<?php
/**
 * AntiGravity Theme - Global Footer
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;
?>

    </div><!-- #content .site-content -->

    <!-- ── Site Footer ──────────────────────────────────────────────────── -->
    <footer class="site-footer" id="colophon" role="contentinfo">

        <!-- Row 1: Widget Columns -->
        <?php get_template_part( 'template-parts/footer/footer-widgets' ); ?>

        <!-- Row 2: Bottom Bar -->
        <?php get_template_part( 'template-parts/footer/footer-bottom' ); ?>

    </footer><!-- .site-footer -->

</div><!-- .site-wrapper -->

<?php wp_footer(); ?>

</body>
</html>
