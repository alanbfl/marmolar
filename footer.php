<footer id="colophon" class="site-footer">
    <div class="footer-container">
        <div class="footer-widget">
            <h3 class="widget-title"><?php echo marmolar_t('footer_about_title'); ?></h3>
            <p><?php echo marmolar_t('footer_about_desc'); ?></p>
        </div>

        <div class="footer-widget">
            <h3 class="widget-title"><?php echo marmolar_t('menu_servicios'); ?></h3>
            <ul>
                <li><?php echo marmolar_t('footer_servicios_1'); ?></li>
                <li><?php echo marmolar_t('footer_servicios_2'); ?></li>
                <li><?php echo marmolar_t('footer_servicios_3'); ?></li>
                <li><?php echo marmolar_t('footer_servicios_4'); ?></li>
            </ul>
        </div>

        <div class="footer-widget">
            <h3 class="widget-title"><?php echo marmolar_t('menu_materiales'); ?></h3>
            <ul>
                <li><?php echo marmolar_t('mat_marmol'); ?></li>
                <li><?php echo marmolar_t('mat_granito'); ?></li>
                <li><?php echo marmolar_t('mat_cuarcitas'); ?></li>
                <li><?php echo marmolar_t('mat_cuarzo'); ?></li>
                <li><?php echo marmolar_t('mat_tecnologica'); ?></li>
                <li><?php echo marmolar_t('mat_natural'); ?></li>
            </ul>
        </div>

        <div class="footer-widget">
            <h3 class="widget-title"><?php echo marmolar_t('menu_contacto'); ?></h3>
            <p>📍 Querétaro, Qro. México</p>
            <p>✉️ <a href="mailto:contacto@marmolar.com">contacto@marmolar.com</a></p>
        </div>
    </div>

    <div class="site-info">
        <p>&copy;
            <?php echo date('Y'); ?> Marmolar. <?php echo marmolar_t('derechos'); ?>
        </p>
    </div><!-- .site-info -->
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>