<?php
/**
 * @author LiemLe<le.buu.liem@gmail.com>
 * @copyright LiemLe
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php
wp_body_open();

do_action( 'joker_theme_footer_theme_header' );
$hotline = Redux::get_option( 'joker_theme_options', 'hotline' );
?>
<!-- Top Red Bar -->
<header class="sticky top-0">
    <div class="bg-primary text-white text-sm hidden md:block">
        <div class="container mx-auto flex justify-between items-center px-4 py-2">
            <!-- Left Links -->
            <div class="flex space-x-6">
                <a href="#" class="hover:underline">Về Lê Cường</a>
                <span >Ai cũng có một cuộc đời đáng sống</span>
            </div>

            <!-- Right Info -->
            <div class="flex items-center space-x-4">
                <a href="<?= home_url() ?>/lien-he" class="flex items-center space-x-1">
                    <i class="fas fa-location-dot text-white"></i>
                    <span>Tìm cửa hàng gần bạn</span>
                </a>
                <div class="bg-white text-red-600 px-4 py-1 rounded-full flex items-center space-x-2">
                    <i class="fas fa-phone-alt"></i>
                    <a href="tel: <?= $hotline ?>" class="font-semibold"><?= $hotline ?></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main White Navigation Bar -->
    <div class="bg-white shadow">
        <div class="container mx-auto flex items-center justify-between">
            <!-- Logo -->
            <div class="text-red-600 font-bold text-xl leading-5">
                <a href="<?= home_url() ?>" class="w-logo inline-block">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-le-cuong.png" alt="Le Cuong" />
                </a>
            </div>

	        <?php
	        wp_nav_menu([
		        'theme_location' => 'main-menu',
		        'container' => 'nav',
		        'container_class' => 'main-nav',
		        'menu_class' => 'hidden md:flex space-x-6 font-semibold text-gray-800 text-xl',
		        'walker' => new Joker_Menu_Walker(),
	        ]);
	        ?>

            <!-- Search Bar -->
            <div>
                <input
                        type="text"
                        placeholder="Gõ để tìm kiếm"
                        class="hidden md:block border border-primary text-sm rounded-full px-4 py-2 placeholder-gray-400 focus:outline-none"
                />
            </div>
        </div>
    </div>
</header>
