<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package niimbot
 */

?>

<?php global $phone, $mail, $tg, $whats; ?>

<footer class="footer">
	<div class="container">

		<div class="footer__inner">

			<?php echo get_custom_logo(); ?>

			<nav class="footer__nav">
				<?php
				wp_nav_menu([
					'menu'            => 'О NIIMBOT - подвал',
					'container'       => false,
					'menu_class'      => '',
					'echo'            => true,
					'fallback_cb'     => 'wp_page_menu',
					'items_wrap'      => '<ul>%3$s</ul>',
					'depth'           => 1,
				]);
				?>
			</nav>

			<!-- <nav class="footer__nav">
				<ul>
					<li class="nav-title">О NIIMBOT</li>
					<li><a href="#">О нас</a></li>
					<li><a href="#">Продукт</a></li>
					<li><a href="#">Приложение</a></li>
					<li><a href="#">Поддержка</a></li>
					<li><a href="#">Статьи</a></li>
				</ul>
			</nav> -->

			<div class="footer__models">
				<div class="footer__models-title nav-title">Модели NIIMBOT</div>

				<div class="footer__models-inner">
					<?php
					wp_nav_menu([
						'menu'            => 'Меню в подвале сайта (слева)',
						'container'       => false,
						'menu_class'      => '',
						'echo'            => true,
						'fallback_cb'     => 'wp_page_menu',
						'items_wrap'      => '<ul>%3$s</ul>',
						'depth'           => 1,
					]);
					?>

					<!-- <ul>
						<li><a href="#">B1</a></li>
						<li><a href="#">B21</a></li>
						<li><a href="#">B31</a></li>
						<li><a href="#">B3S</a></li>
						<li><a href="#">D11</a></li>
					</ul> -->

					<?php
					wp_nav_menu([
						'menu'            => 'Меню в подвале сайта (справа)',
						'container'       => false,
						'menu_class'      => '',
						'echo'            => true,
						'fallback_cb'     => 'wp_page_menu',
						'items_wrap'      => '<ul>%3$s</ul>',
						'depth'           => 1,
					]);
					?>

					<!-- <ul>
						<li><a href="#">D110</a></li>
						<li><a href="#">H1S</a></li>
						<li><a href="#">M2H</a></li>
						<li><a href="#">B3S</a></li>
						<li><a href="#">N1(B18)</a></li>
					</ul> -->

				</div>

			</div>

			<div class="footer__support">
				<div class="footer__support-title nav-title">Поддержка</div>
				<a href="mailto:<?php echo $mail; ?>" class="footer__support-mail"><?php echo get_field('mail', 'option'); ?></a>

				<div class="footer__support-social">
					<a href="https://wa.me/<?php echo $whats; ?>"><img src="<?php echo bloginfo('template_url'); ?>/assets/icons/whats.svg" alt="WhatsApp"></a>
					<a href="https://t.me/<?php echo $tg; ?>"><img src="<?php echo bloginfo('template_url'); ?>/assets/icons/tg.svg" alt="Telegram"></a>
					<a href="tel:<?php echo substr_replace(preg_replace("/[^0-9]/", '', $phone), '+7', 0, 1); ?>"><img src="<?php echo bloginfo('template_url'); ?>/assets/icons/phone.svg" alt="Позвонить"></a>
				</div>

				<a href="#" class="footer__policy">Политикой конфиденциальности</a>
				<a href="#" class="footer__policy">Правила обработки данных</a>

			</div>

		</div>

	</div>
</footer>

<div class="overlay"></div>

<?php wp_footer(); ?>

</body>

</html>