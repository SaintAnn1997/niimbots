<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package niimbot
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="header">
		<div class="container">

			<div class="header__wrapper">
				<?php echo get_custom_logo(); ?>

				<nav class="header__nav">
					<?php
					wp_nav_menu([
						'menu'            => 'О NIIMBOT',
						'container'       => false,
						'menu_class'      => '',
						'echo'            => true,
						'fallback_cb'     => 'wp_page_menu',
						'items_wrap'      => '<ul>%3$s</ul>',
						'depth'           => 1,
					]);
					?>
				</nav>

				<div class="hamburger">
					<span></span>
					<span class="middle"></span>
					<span></span>
				</div>

			</div>

		</div>
	</header>