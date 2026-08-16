<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <!-- Google Tag Manager -->
  <script>(function (w, d, s, l, i) {
      w[l] = w[l] || []; w[l].push({
        'gtm.start':
          new Date().getTime(), event: 'gtm.js'
      }); var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
          'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-N7RCV5N8');</script>
  <!-- End Google Tag Manager -->

  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/marmolar_logo.jpg'); ?>" />
  <link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/marmolar_logo.jpg'); ?>" />
  <meta name="description"
    content="Expertos en corte de piedra, corte de granito e instalación de encimera de cocina. Suministro, instalación y corte de mármol en Querétaro de la más alta calidad.">

  <!-- Schema.org LocalBusiness Markup -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "HomeAndConstructionBusiness",
      "name": "Marmolar",
      "image": "<?php echo esc_url(get_template_directory_uri() . '/assets/images/marmolar_logo.jpg'); ?>",
      "description": "Especialistas en suministro, instalación y corte de mármol, corte de granito y piedra, y la instalación de encimeras de cocina y baños en Querétaro.",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Querétaro",
        "addressRegion": "Qro.",
        "addressCountry": "MX"
      },
      "email": "contacto@marmolar.com",
      "priceRange": "$$",
      "areaServed": {
        "@type": "State",
        "name": "Querétaro"
      },
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Servicios de Piedra y Superficies",
        "itemListElement": [
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Corte de piedra"
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Corte de granito"
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Instalación de encimera de cocina"
            }
          },
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Service",
              "name": "Instalación y corte de mármol"
            }
          }
        ]
      }
    }
    </script>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N7RCV5N8" height="0" width="0"
      style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->

  <?php wp_body_open(); ?>

  <div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'marmolar'); ?></a>

    <header id="masthead" class="site-header">
      <div class="header-container">
        <div class="site-branding">
          <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/marmolar_logo.jpg'); ?>" alt="Marmolar"
              style="height: 60px; width: auto; mix-blend-mode: screen;">
          </a>
        </div><!-- .site-branding -->

        <nav id="site-navigation" class="main-navigation">
          <button class="menu-toggle" aria-controls="primary-menu"
            aria-expanded="false"><?php esc_html_e('Menu', 'marmolar'); ?></button>
          
          <ul id="primary-menu" class="nav-menu">
            <li><a href="#servicios"><?php echo marmolar_t('menu_servicios'); ?></a></li>
            <li><a href="#materiales"><?php echo marmolar_t('menu_materiales'); ?></a></li>
            <li><a href="#contacto"><?php echo marmolar_t('menu_contacto'); ?></a></li>
            <li class="lang-switcher" style="display: flex; gap: 5px; align-items: center;">
                <a href="?lang=es" style="<?php echo (!isset($_COOKIE['marmolar_lang']) || $_COOKIE['marmolar_lang'] === 'es') ? 'font-weight:600; color:var(--color-primary);' : 'opacity:0.6;'; ?>">ES</a> 
                <span style="opacity:0.6;">|</span> 
                <a href="?lang=en" style="<?php echo (isset($_COOKIE['marmolar_lang']) && $_COOKIE['marmolar_lang'] === 'en') ? 'font-weight:600; color:var(--color-primary);' : 'opacity:0.6;'; ?>">EN</a>
            </li>
          </ul>
        </nav><!-- #site-navigation -->

        <div class="header-actions">
          <a href="#contacto" class="btn btn-primary"><?php echo marmolar_t('cotizar_btn'); ?></a>
        </div>
      </div>
    </header><!-- #masthead -->