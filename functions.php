<?php

/**
 * niimbot functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package niimbot
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function niimbot_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on niimbot, use a find and replace
		* to change 'niimbot' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('niimbot', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'niimbot'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'niimbot_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 134,
			'width'       => 44,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'menu-header' => esc_html__('Меню в шапке сайта', 'niimbot'),
			'menu-footer' => esc_html__('Меню в подвале сайта', 'niimbot'),
			'menu-footer-left' => esc_html__('Меню с моделями в подвале сайта слева', 'niimbot'),
			'menu-footer-right' => esc_html__('Меню с моделями в подвале сайта справа', 'niimbot'),
		)
	);
}
add_action('after_setup_theme', 'niimbot_setup');

function niimbot_change_logo_class($html)
{
	$html = str_replace('custom-logo-link', 'logo', $html);
	return $html;
}
add_filter('get_custom_logo', 'niimbot_change_logo_class');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function niimbot_content_width()
{
	$GLOBALS['content_width'] = apply_filters('niimbot_content_width', 640);
}
add_action('after_setup_theme', 'niimbot_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function niimbot_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'niimbot'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'niimbot'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'niimbot_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function niimbot_scripts()
{
	wp_enqueue_style('niimbot-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('niimbot-style', 'rtl', 'replace');

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}

	// Подключение Swiper через CDN
	wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);

	// Подключение стилей Swiper через CDN
	wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);

	// Подключение gsap через CDN
	wp_enqueue_script('gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js', array(), null, true);

	// Подключение ScrollTrigger через CDN
	wp_enqueue_script('ScrollTrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js', array(), null, true);

	// Подключение стилей
	wp_enqueue_style('niimbot-style', get_stylesheet_uri());
	wp_enqueue_style('niimbot-style-reset', get_template_directory_uri() . '/assets/css/reset.css', array());
	wp_enqueue_style('niimbot-style-main', get_template_directory_uri() . '/assets/css/style.css', array());

	// Подключение скриптов

	wp_enqueue_script('product-gallery', get_template_directory_uri() . '/js/product-gallery.js', ['swiper'], null, true);
	wp_localize_script('product-gallery', 'productGalleryData', [
		'postId' => get_the_ID(),
		'ajaxUrl' => admin_url('admin-ajax.php'),
	]);

	wp_enqueue_script('products-category', get_template_directory_uri() . '/js/ajaxloadProductsCategory', null, true);
	wp_localize_script('products-category', 'ajax_object', [
		'ajaxurl' => admin_url('admin-ajax.php'),
	]);

	wp_enqueue_script('models-chars', get_template_directory_uri() . '/js/ajaxModelsChars', null, true);
	wp_localize_script('models-chars', 'ajax_object', [
		'ajaxurl' => admin_url('admin-ajax.php'),
	]);

	wp_enqueue_script('jquery');
	wp_enqueue_script('niimbot_scripts', get_template_directory_uri() . '/js/bundle.js', array(), null,  true);

	// Подключение шрифтов 
	wp_enqueue_style('niimbot_inter', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap', array(), null);
}

add_action('wp_enqueue_scripts', 'niimbot_scripts');

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';


// Скрытие версии WP
add_filter('the_generator', '__return_empty_string');

function  niimbot_remove_ver_css_js($src, $handle)
{
	if (strpos($src, 'ver='))
		$src = remove_query_arg('ver', $src);
	return $src;
}
add_filter('style_loader_src', 'niimbot_remove_ver_css_js', 9999, 2);
add_filter('script_loader_src', 'niimbot_remove_ver_css_js', 9999, 2);


// Регистрация пользовательских типов записей

function niimbot_register_post_types()
{

	// Каталог товаров
	register_post_type('products', [
		'labels' => [
			'name'               => 'Каталог товаров',
			'singular_name'      => 'Каталог товаров',
			'add_new'            => 'Добавить товар',
			'add_new_item'       => 'Добавление товара',
			'edit_item'          => 'Редактирование товара',
			'not_found'          => 'Не найдено',
			'not_found_in_trash' => 'Не найдено в корзине',
			'menu_name'          => 'Каталог товаров',
		],
		'public'             => true,
		'show_in_nav_menus'   => true,
		'menu_icon'          => 'dashicons-products',
		'hierarchical'       => false,
		'supports'           => ['title', 'editor', 'thumbnail', 'author'],
		'has_archive'        => true,
		'rewrite'            => [
			'slug' => 'catalog'
		],
		'taxonomies'         => ['product-category', 'product-tag'],
		'show_in_rest'       => false,
		'query_var'          => true,
	]);
}

add_action('init', 'niimbot_register_post_types');

// Регистрация таксономи
function niimbot_register_taxonomies()
{

	register_taxonomy(
		'product-category',
		['products'],
		[
			'labels' => [
				'name'              => 'Категории товаров',
				'singular_name'     => 'Категория товара',
				'search_items'      => 'Поиск категорий',
				'all_items'         => 'Все категории',
				'edit_item'         => 'Редактировать категорию',
				'update_item'       => 'Обновить категорию',
				'add_new_item'      => 'Добавить новую категорию',
				'new_item_name'     => 'Название новой категории',
				'menu_name'         => 'Категории товаров',
			],
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'rewrite'            => [
				'slug' => 'catalog-category'
			],
		]
	);
}

add_action('init', 'niimbot_register_taxonomies');

// Страница с основными / глобальными настройками сайта

acf_add_options_page(array(
	'page_title' => 'Настройки сайта',
	'menu_title' => 'Настройки сайта',
	'menu_slug'  => 'settings',
	'capability' => 'edit_pages',
	'icon_url'   => 'dashicons-admin-generic',
	'position'   => 6.1,
	'autoload'   => true
));

// Переключение изображения товара при смене цвета

function niimbot_load_color_gallery_callback()
{
	$post_id = intval($_POST['post_id'] ?? 0);
	$color_index = intval($_POST['color_index'] ?? 0);

	if (!$post_id) {
		wp_send_json_error('Invalid post ID');
	}

	$colors = get_field('colors', $post_id);
	if (empty($colors) || !isset($colors[$color_index])) {
		wp_send_json_error('Color not found');
	}

	$color = $colors[$color_index];

	// Миниатюры
	ob_start();
	if (!empty($color['thumb_gallery'])) {
		foreach ($color['thumb_gallery'] as $index => $thumb) {
			$active_class = ($index === 0) ? 'active' : '';
?>
			<div class="single-product__thumb swiper-slide <?php echo $active_class; ?>">
				<img src="<?php echo esc_url($thumb['url']); ?>" alt="<?php echo esc_attr($thumb['alt']); ?>">
			</div>
		<?php
		}
	}
	$thumbs_html = ob_get_clean();

	// Основные изображения
	ob_start();
	if (!empty($color['color_gallery'])) {
		foreach ($color['color_gallery'] as $img) {
		?>
			<div class="single-product__main-img swiper-slide">
				<img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt']); ?>">
			</div>
		<?php
		}
	}
	$main_imgs_html = ob_get_clean();

	ob_start();
	if (!empty($color['color_links_ozon'])) {
		?>
		<a href="<?php echo esc_url($color['color_links_ozon']); ?>" class="single-product__shop-btn" target="_blank" rel="noopener">OZON</a>
	<?php
	} else {
	}
	if (!empty($color['color_links_wb'])) {
	?>
		<a href="<?php echo esc_url($color['color_links_wb']); ?>" class="single-product__shop-btn" target="_blank" rel="noopener">WB</a>
	<?php
	}
	if (!empty($color['color_links_yam'])) {
	?>
		<a href="<?php echo esc_url($color['color_links_yam']); ?>" class="single-product__shop-btn" target="_blank" rel="noopener">Я.Маркет</a>
<?php
	}
	$shops_html = ob_get_clean();

	wp_send_json_success([
		'thumbs_html' => $thumbs_html,
		'main_imgs_html' => $main_imgs_html,
		'shops_html' => $shops_html,
	]);
}

add_action('wp_ajax_load_color_gallery', 'niimbot_load_color_gallery_callback');
add_action('wp_ajax_nopriv_load_color_gallery', 'niimbot_load_color_gallery_callback');

// Подгрузка товаров по категориям

function niimbot_load_products_by_category()
{
	$term_id = intval($_POST['term_id'] ?? 0);

	$products = get_posts([
		'post_type' => 'products',
		'posts_per_page' => -1,
		'tax_query' => [
			[
				'taxonomy' => 'product-category',
				'field' => 'term_id',
				'terms' => $term_id,
			],
		],
	]);

	if (empty($products)) {
		wp_send_json_error('Товары не найдены');
		wp_die();
	}


	$html = '';
	foreach ($products as $product) {
		ob_start();
		get_template_part('template-parts/product-slide', null, ['product' => $product]);
		$html .= ob_get_clean();
	}

	wp_send_json_success(['html' => $html]);
	wp_die();
}

add_action('wp_ajax_load_products_by_category', 'niimbot_load_products_by_category');
add_action('wp_ajax_nopriv_load_products_by_category', 'niimbot_load_products_by_category');

function niimbot_set_global_contacts()
{
	global $phone, $mail, $tg, $whats;

	$phone = get_field('tel', 'option');
	$mail  = get_field('mail', 'option');
	$tg    = get_field('telegram', 'option');
	$whats = get_field('whatsapp', 'option');
}
add_action('init', 'niimbot_set_global_contacts');

function niimbot_get_product_chars()
{
	$id = intval($_GET['id']);
	if (!$id) wp_die();

	ob_start();
	get_template_part('template-parts/model-chars', null, ['product_id' => $id]);
	echo ob_get_clean();
	wp_die();
}

add_action('wp_ajax_get_product_chars', 'niimbot_get_product_chars');
add_action('wp_ajax_nopriv_get_product_chars', 'niimbot_get_product_chars');
