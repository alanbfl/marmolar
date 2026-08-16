<?php
/**
 * The template for displaying the front page
 *
 * @package Marmolar
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="screen-reader-text"
                style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0;">
                <?php echo marmolar_t('hero_title'); ?></h1>
            <h2 class="hero-title"><?php echo marmolar_t('hero_title'); ?></h2>
            <a href="#contacto" class="btn btn-primary btn-large"><?php echo marmolar_t('cotizar_btn'); ?></a>
            <a href="#servicios" class="btn btn-outline btn-large"><?php echo marmolar_t('nuestros_servicios_btn'); ?></a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="servicios" class="services-section section-padding">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php echo marmolar_t('servicios_title'); ?></h2>
                <p><?php echo marmolar_t('servicios_desc'); ?></p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/suministro.png'); ?>"
                        alt="<?php echo esc_attr(marmolar_t('serv_suministro')); ?>" class="service-img">
                    <h3><?php echo marmolar_t('serv_suministro'); ?></h3>
                    <p><?php echo marmolar_t('serv_suministro_desc'); ?></p>
                </div>
                <div class="service-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/transformacion.png'); ?>"
                        alt="<?php echo esc_attr(marmolar_t('serv_transformacion')); ?>" class="service-img">
                    <h3><?php echo marmolar_t('serv_transformacion'); ?></h3>
                    <p><?php echo marmolar_t('serv_transformacion_desc'); ?></p>
                </div>
                <div class="service-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/instalacion.png'); ?>"
                        alt="<?php echo esc_attr(marmolar_t('serv_instalacion')); ?>" class="service-img">
                    <h3><?php echo marmolar_t('serv_instalacion'); ?></h3>
                    <p><?php echo marmolar_t('serv_instalacion_desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Materials Section -->
    <section id="materiales" class="materials-section section-padding bg-light">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php echo marmolar_t('materiales_title'); ?></h2>
                <p><?php echo marmolar_t('materiales_desc'); ?></p>
            </div>
            <div class="materials-grid">
                <div class="material-card">
                    <h3><?php echo marmolar_t('mat_marmol'); ?></h3>
                    <p><?php echo marmolar_t('mat_marmol_desc'); ?></p>
                </div>
                <div class="material-card">
                    <h3><?php echo marmolar_t('mat_granito'); ?></h3>
                    <p><?php echo marmolar_t('mat_granito_desc'); ?></p>
                </div>
                <div class="material-card">
                    <h3><?php echo marmolar_t('mat_cuarcitas'); ?></h3>
                    <p><?php echo marmolar_t('mat_cuarcitas_desc'); ?></p>
                </div>
                <div class="material-card">
                    <h3><?php echo marmolar_t('mat_cuarzo'); ?></h3>
                    <p><?php echo marmolar_t('mat_cuarzo_desc'); ?></p>
                </div>
                <div class="material-card">
                    <h3><?php echo marmolar_t('mat_tecnologica'); ?></h3>
                    <p><?php echo marmolar_t('mat_tecnologica_desc'); ?></p>
                </div>
                <div class="material-card">
                    <h3><?php echo marmolar_t('mat_natural'); ?></h3>
                    <p><?php echo marmolar_t('mat_natural_desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA / Contact Section -->
    <section id="contacto" class="contact-section section-padding">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h2><?php echo marmolar_t('contacto_title'); ?></h2>
                    <p><?php echo marmolar_t('contacto_desc'); ?></p>

                    <div class="contact-details">
                        <p><strong><?php echo marmolar_t('ubicacion'); ?></strong> Querétaro, Qro. México</p>
                        <p><strong><?php echo marmolar_t('email_label'); ?></strong> contacto@marmolar.com</p>
                    </div>
                </div>
                <div class="contact-form">
                    <?php
                    if (isset($_GET['status'])) {
                        if ($_GET['status'] == 'success') {
                            echo '<p style="color: #2e7d32; font-weight: 600; padding: 10px; background: #e8f5e9; border-radius: 4px; margin-bottom: 2rem;">' . marmolar_t('msg_success') . '</p>';
                        } elseif ($_GET['status'] == 'error') {
                            echo '<p style="color: #c62828; font-weight: 600; padding: 10px; background: #ffebee; border-radius: 4px; margin-bottom: 2rem;">' . marmolar_t('msg_error') . '</p>';
                        }
                    }
                    ?>
                    
                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="multi-step-form">
                        <input type="hidden" name="action" value="marmolar_contact">
                        <?php wp_nonce_field('marmolar_contact_action', 'marmolar_contact_nonce'); ?>
                        <input type="hidden" name="space" id="step-1-value" value="">
                        <input type="hidden" name="material" id="step-2-value" value="">
                        
                        <!-- Step Indicator -->
                        <div class="step-indicator">
                            <div class="step active">1</div>
                            <div class="step">2</div>
                            <div class="step">3</div>
                        </div>

                        <!-- Step 1: Space -->
                        <div class="step-panel active" id="step-1">
                            <h3 class="step-title"><?php echo marmolar_t('step_1_title'); ?></h3>
                            <div class="option-grid">
                                <div class="option-card" data-value="Cocina">
                                    <span class="option-card-title"><?php echo marmolar_t('opt_cocina'); ?></span>
                                </div>
                                <div class="option-card" data-value="Baño">
                                    <span class="option-card-title"><?php echo marmolar_t('opt_bano'); ?></span>
                                </div>
                                <div class="option-card" data-value="Pisos">
                                    <span class="option-card-title"><?php echo marmolar_t('opt_pisos'); ?></span>
                                </div>
                                <div class="option-card" data-value="Fachada">
                                    <span class="option-card-title"><?php echo marmolar_t('opt_fachada'); ?></span>
                                </div>
                                <div class="option-card" data-value="Exterior">
                                    <span class="option-card-title"><?php echo marmolar_t('opt_exterior'); ?></span>
                                </div>
                                <div class="option-card" data-value="Otro">
                                    <span class="option-card-title"><?php echo marmolar_t('opt_otro'); ?></span>
                                </div>
                            </div>
                            <p class="alert-message"><?php echo marmolar_t('alert_selection'); ?></p>
                            <div class="step-actions center-btn">
                                <button type="button" class="btn btn-primary" onclick="nextStep(1)"><?php echo marmolar_t('btn_next'); ?></button>
                            </div>
                        </div>

                        <!-- Step 2: Material -->
                        <div class="step-panel" id="step-2">
                            <h3 class="step-title"><?php echo marmolar_t('step_2_title'); ?></h3>
                            <div class="option-grid">
                                <div class="option-card" data-value="Granito">
                                    <span class="option-card-title"><?php echo marmolar_t('mat_granito'); ?></span>
                                </div>
                                <div class="option-card" data-value="Mármol">
                                    <span class="option-card-title"><?php echo marmolar_t('mat_marmol'); ?></span>
                                </div>
                                <div class="option-card" data-value="Cuarzo">
                                    <span class="option-card-title"><?php echo marmolar_t('mat_cuarzo'); ?></span>
                                </div>
                                <div class="option-card" data-value="Piedra Sinterizada">
                                    <span class="option-card-title"><?php echo marmolar_t('mat_sinterizada'); ?></span>
                                </div>
                                <div class="option-card" data-value="Cuarcita">
                                    <span class="option-card-title"><?php echo marmolar_t('mat_cuarcita'); ?></span>
                                </div>
                                <div class="option-card" data-value="Asesoria">
                                    <span class="option-card-title"><?php echo marmolar_t('mat_asesoria'); ?></span>
                                </div>
                            </div>
                            <p class="alert-message"><?php echo marmolar_t('alert_selection'); ?></p>
                            <div class="step-actions">
                                <button type="button" class="btn btn-outline" onclick="prevStep(2)"><?php echo marmolar_t('btn_prev'); ?></button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)"><?php echo marmolar_t('btn_next'); ?></button>
                            </div>
                        </div>

                        <!-- Step 3: Contact Details -->
                        <div class="step-panel" id="step-3">
                            <h3 class="step-title"><?php echo marmolar_t('step_3_title'); ?></h3>
                            <p class="step-subtitle"><?php echo marmolar_t('step_3_subtitle'); ?></p>
                            
                            <div class="form-group">
                                <label for="name"><?php echo marmolar_t('form_name'); ?></label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email"><?php echo marmolar_t('form_email'); ?></label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone"><?php echo marmolar_t('form_phone'); ?></label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="message"><?php echo marmolar_t('form_message'); ?></label>
                                <textarea id="message" name="message" rows="3" required></textarea>
                            </div>
                            <div class="step-actions">
                                <button type="button" class="btn btn-outline" onclick="prevStep(3)"><?php echo marmolar_t('btn_prev'); ?></button>
                                <button type="submit" class="btn btn-primary"><?php echo marmolar_t('form_submit'); ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
