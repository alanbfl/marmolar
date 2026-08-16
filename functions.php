<?php
/**
 * Marmolar theme functions and definitions
 */

if (!function_exists('marmolar_setup')):
	function marmolar_setup()
	{
		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		// Let WordPress manage the document title.
		add_theme_support('title-tag');

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support('post-thumbnails');

		// Register menus
		register_nav_menus(
			array(
				'menu-1' => esc_html__('Primary', 'marmolar'),
				'footer' => esc_html__('Footer Menu', 'marmolar'),
			)
		);

		// Switch default core markup for search form, comment form, and comments
		// to output valid HTML5.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
	}
endif;
add_action('after_setup_theme', 'marmolar_setup');

/**
 * Enqueue scripts and styles.
 */
function marmolar_scripts()
{
	// Google Fonts
	wp_enqueue_style('marmolar-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap', array(), null);

	// Theme stylesheet
	wp_enqueue_style('marmolar-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));

	// Main Custom CSS
	wp_enqueue_style('marmolar-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), wp_get_theme()->get('Version'));

	// Main Custom JS
	wp_enqueue_script('marmolar-main-script', get_template_directory_uri() . '/assets/js/main.js', array(), wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts', 'marmolar_scripts');

/**
 * Handle Contact Form Submission
 */
function marmolar_process_contact_form()
{
	if ($_SERVER['REQUEST_METHOD'] !== 'POST')
		return;

	if (!isset($_POST['marmolar_contact_nonce']) || !wp_verify_nonce($_POST['marmolar_contact_nonce'], 'marmolar_contact_action')) {
		wp_die('Error de seguridad. Por favor, intenta nuevamente.');
	}

	// Sanitize input
	$name = sanitize_text_field($_POST['name'] ?? '');
	$email = sanitize_email($_POST['email'] ?? '');
	$phone = sanitize_text_field($_POST['phone'] ?? '');
	$space = sanitize_text_field($_POST['space'] ?? 'No especificado');
	$material = sanitize_text_field($_POST['material'] ?? 'No especificado');
	$message = sanitize_textarea_field($_POST['message'] ?? '');

	// Validation
	if (empty($name) || empty($email) || empty($phone)) {
		wp_redirect(home_url('/#contacto?status=error'));
		exit;
	}

	// Email Settings
	$to = 'contacto@marmolar.com'; // Updated email address
	$subject = 'Nueva Cotización web - ' . $name;

	$body = "Has recibido un nuevo mensaje desde el cotizador web de Marmolar:\n\n";
	$body .= "Nombre: $name\n";
	$body .= "Email: $email\n";
	$body .= "Teléfono: $phone\n";
	$body .= "Espacio a transformar: $space\n";
	$body .= "Material deseado: $material\n";
	$body .= "Mensaje / Detalles:\n$message\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $email
	);

	// Send the email
	wp_mail($to, $subject, $body, $headers);

	// Redirect back to homepage with success parameter
	wp_redirect(home_url('/#contacto?status=success'));
	exit;
}
add_action('admin_post_nopriv_marmolar_contact', 'marmolar_process_contact_form');
add_action('admin_post_marmolar_contact', 'marmolar_process_contact_form');

/**
 * Handle Language Cookies
 */
function marmolar_language_setup() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['es', 'en'])) {
        setcookie('marmolar_lang', $_GET['lang'], time() + (86400 * 30), "/");
        $_COOKIE['marmolar_lang'] = $_GET['lang']; // update immediately for current page load
    }
}
add_action('init', 'marmolar_language_setup');

/**
 * Custom Native Translation Dictionary
 */
function marmolar_t($key) {
    $lang = isset($_COOKIE['marmolar_lang']) && in_array($_COOKIE['marmolar_lang'], ['es', 'en']) ? $_COOKIE['marmolar_lang'] : 'es';
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['es', 'en'])) {
        $lang = $_GET['lang'];
    }
    
    $translations = [
        // Menu
        'menu_servicios' => ['es' => 'Servicios', 'en' => 'Services'],
        'menu_materiales' => ['es' => 'Materiales', 'en' => 'Materials'],
        'menu_contacto' => ['es' => 'Contacto', 'en' => 'Contact'],
        'cotizar_btn' => ['es' => 'Cotizar Proyecto', 'en' => 'Request Quote'],
        
        // Hero
        'hero_title' => [
            'es' => 'Diseño, transformación e instalación para proyectos exclusivos y de alto nivel.',
            'en' => 'Design, fabrication, and installation for exclusive and high-end projects.'
        ],
        'nuestros_servicios_btn' => ['es' => 'Nuestros Servicios', 'en' => 'Our Services'],
        
        // Services Section
        'servicios_title' => ['es' => 'Nuestros Servicios', 'en' => 'Our Services'],
        'servicios_desc' => [
            'es' => 'Expertos en transformación de superficies con precisión y calidad inigualable.', 
            'en' => 'Experts in surface fabrication with unmatched precision and quality.'
        ],
        'serv_suministro' => ['es' => 'Suministro', 'en' => 'Supply'],
        'serv_suministro_desc' => [
            'es' => 'Contamos con un amplio catálogo de las mejores placas de piedra natural y sinterizada a nivel mundial.',
            'en' => 'We offer a wide catalog of the best natural and sintered stone slabs worldwide.'
        ],
        'serv_transformacion' => ['es' => 'Transformación', 'en' => 'Fabrication'],
        'serv_transformacion_desc' => [
            'es' => 'Especialistas en corte de granito, corte de piedra natural y tecnológica, corte de mármol y cuarcitas. Utilizamos tecnología de punta para cortes exactos, pulidos finos y acabados perfectos de acuerdo a tus planos.',
            'en' => 'Specialists in cutting granite, natural and technological stone, marble, and quartzites. We use cutting-edge technology for exact cuts, fine polishing, and perfect finishes according to your plans.'
        ],
        'serv_instalacion' => ['es' => 'Instalación Profesional', 'en' => 'Professional Installation'],
        'serv_instalacion_desc' => [
            'es' => 'Nuestro equipo de expertos asegura una instalación impecable en cocinas, baños, fachadas y pisos.',
            'en' => 'Our team of experts ensures flawless installation in kitchens, bathrooms, facades, and floors.'
        ],
        
        // Materials Section
        'materiales_title' => ['es' => 'Materiales Premium', 'en' => 'Premium Materials'],
        'materiales_desc' => ['es' => 'Trabajamos con las mejores marcas y piedras naturales del mercado.', 'en' => 'We work with the best brands and natural stones on the market.'],
        'mat_marmol' => ['es' => 'Mármol', 'en' => 'Marble'],
        'mat_marmol_desc' => ['es' => 'Elegancia clásica y atemporal para pisos, baños y recubrimientos.', 'en' => 'Classic and timeless elegance for floors, bathrooms, and cladding.'],
        'mat_granito' => ['es' => 'Granito', 'en' => 'Granite'],
        'mat_granito_desc' => ['es' => 'Resistencia extrema y belleza natural, ideal para barras de cocina.', 'en' => 'Extreme resistance and natural beauty, ideal for kitchen countertops.'],
        'mat_cuarcitas' => ['es' => 'Cuarcitas', 'en' => 'Quartzite'],
        'mat_cuarcitas_desc' => ['es' => 'Máxima durabilidad con vetas y colores exóticos, uniendo belleza y resistencia inigualable.', 'en' => 'Maximum durability with exotic veins and colors, uniting beauty and unmatched resistance.'],
        'mat_cuarzo' => ['es' => 'Cuarzo', 'en' => 'Quartz'],
        'mat_cuarzo_desc' => ['es' => 'Superficies no porosas, higiénicas y con diseños vanguardistas.', 'en' => 'Non-porous, hygienic surfaces with avant-garde designs.'],
        'mat_tecnologica' => ['es' => 'Piedra tecnológica', 'en' => 'Sintered Stone'],
        'mat_tecnologica_desc' => ['es' => 'Superficies ultracompactas y sinterizadas de alta resistencia, perfectas para interiores y exteriores.', 'en' => 'Ultra-compact and sintered high-resistance surfaces, perfect for indoor and outdoor use.'],
        'mat_natural' => ['es' => 'Piedra natural', 'en' => 'Natural Stone'],
        'mat_natural_desc' => ['es' => 'Materiales nobles y atemporales con texturas y diseños únicos creados por la naturaleza.', 'en' => 'Noble and timeless materials with unique textures and designs created by nature.'],
        
        // Contact & Multi-step Section
        'contacto_title' => ['es' => 'Inicia tu proyecto en 3 pasos', 'en' => 'Start your project in 3 steps'],
        'contacto_desc' => [
            'es' => 'Construyamos algo extraordinario. Completa este breve formulario y prepararemos una propuesta a tu medida.',
            'en' => 'Let\'s build something extraordinary. Complete this short form and we will prepare a custom proposal for you.'
        ],
        'ubicacion' => ['es' => 'Ubicación:', 'en' => 'Location:'],
        'telefono' => ['es' => 'Teléfono:', 'en' => 'Phone:'],
        'email_label' => ['es' => 'Email:', 'en' => 'Email:'],
        
        // Multi-Step Steps Labels
        'step_1_label' => ['es' => 'Paso 1', 'en' => 'Step 1'],
        'step_2_label' => ['es' => 'Paso 2', 'en' => 'Step 2'],
        'step_3_label' => ['es' => 'Paso 3', 'en' => 'Step 3'],
        
        'step_1_title' => ['es' => '¿Qué vas a transformar?', 'en' => 'What are you transforming?'],
        'step_2_title' => ['es' => 'Elige tu material ideal', 'en' => 'Choose your ideal material'],
        'step_3_title' => ['es' => 'Agendemos una revisión', 'en' => 'Let\'s schedule a review'],
        'step_3_subtitle' => [
            'es' => 'Déjanos tus datos para ponernos en contacto y revisar los detalles o medidas exactas de tu proyecto.', 
            'en' => 'Leave your details so we can get in touch and review the exact measurements or details of your project.'
        ],
        
        // Step Options
        'opt_cocina' => ['es' => 'Cocina', 'en' => 'Kitchen'],
        'opt_bano' => ['es' => 'Baño', 'en' => 'Bathroom'],
        'opt_pisos' => ['es' => 'Pisos / Escaleras', 'en' => 'Floors / Stairs'],
        'opt_fachada' => ['es' => 'Fachada', 'en' => 'Facade'],
        'opt_exterior' => ['es' => 'Exterior', 'en' => 'Outdoor'],
        'opt_otro' => ['es' => 'Otro', 'en' => 'Other'],
        
        'mat_granito' => ['es' => 'Granito', 'en' => 'Granite'],
        'mat_marmol' => ['es' => 'Mármol', 'en' => 'Marble'],
        'mat_cuarzo' => ['es' => 'Cuarzo', 'en' => 'Quartz'],
        'mat_sinterizada' => ['es' => 'Piedra Sinterizada', 'en' => 'Sintered Stone'],
        'mat_cuarcita' => ['es' => 'Cuarcita', 'en' => 'Quartzite'],
        'mat_asesoria' => ['es' => 'Aún no sé, necesito asesoría', 'en' => 'I don\'t know yet, I need advice'],
        
        // Navigation & Validation
        'btn_next' => ['es' => 'Siguiente Paso', 'en' => 'Next Step'],
        'btn_prev' => ['es' => 'Atrás', 'en' => 'Back'],
        'alert_selection' => ['es' => 'Por favor, selecciona una opción para continuar.', 'en' => 'Please select an option to continue.'],
        
        // Form Fields
        'form_name' => ['es' => 'Nombre Completo', 'en' => 'Full Name'],
        'form_email' => ['es' => 'Correo Electrónico', 'en' => 'Email Address'],
        'form_phone' => ['es' => 'Teléfono', 'en' => 'Phone'],
        'form_message' => ['es' => 'Detalles / Enfoque de Proyecto', 'en' => 'Details / Project Vision'],
        'form_submit' => ['es' => 'Solicitar Contacto y Revisión', 'en' => 'Request Contact and Review'],
        
        // Footer
        'footer_about_title' => ['es' => 'Marmolar', 'en' => 'Marmolar'],
        'footer_about_desc' => [
            'es' => 'Especialistas en suministro, corte e instalación de superficies premium en Querétaro. Calidad y precisión en cada proyecto.',
            'en' => 'Specialists in supply, fabrication, and installation of premium surfaces in Queretaro. Quality and precision in every project.'
        ],
        'footer_servicios_1' => ['es' => 'Suministro de Materiales', 'en' => 'Material Supply'],
        'footer_servicios_2' => ['es' => 'Corte y Transformación', 'en' => 'Cutting and Fabrication'],
        'footer_servicios_3' => ['es' => 'Instalación Profesional', 'en' => 'Professional Installation'],
        'footer_servicios_4' => ['es' => 'Asesoría en Proyectos', 'en' => 'Project Consulting'],
        'derechos' => ['es' => 'Todos los derechos reservados.', 'en' => 'All rights reserved.'],
        
        // Success & Error Messages
        'msg_success' => [
            'es' => '¡Gracias! Hemos recibido tu mensaje y te contactaremos pronto.',
            'en' => 'Thank you! We have received your message and will contact you shortly.'
        ],
        'msg_error' => [
            'es' => 'Por favor completa todos los campos requeridos.',
            'en' => 'Please fill in all required fields.'
        ]
    ];
    
    return isset($translations[$key][$lang]) ? $translations[$key][$lang] : $key;
}

