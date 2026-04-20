<?php
/**
 * @author LiemLe<le.buu.liem@gmail.com>
 * @copyright LiemLe
 */
?>
<?php
$hotline = Redux::get_option( 'joker_theme_options', 'hotline' );
?>

<footer class="bg-red-600 text-white pt-8 pb-8 px-4 rounded-t-3xl">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
        <!-- Company Info -->
        <div>
            <h2 class="text-2xl font-bold mb-2">
                <img class="w-logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-le-cuong.png" alt="Le Cuong" />
            </h2>
            <p class="text-sm mb-1 mt-2">
                <a href="https://maps.app.goo.gl/x7KEQRLQs3fN2Fyc8" class="font-semibold text-[#0573FF]" target="_blank">194 Đồng Đen, Phường 14, Tân Bình, TP HCM</a>
            </p>
            <div class="mb-2">
                <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.287795791408!2d106.64020677566832!3d10.789255689360262!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752fd3a9073d37%3A0xefb765ed7d5a2c70!2zQ-G6p20gxJDhu5MgTMOqIEPGsOG7nW5n!5e0!3m2!1sen!2s!4v1747658237218!5m2!1sen!2s"
                        width="100%"
                        height="250"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p class="text-sm mb-2 mt-4"><a href="tel: <?= $hotline ?>">📞 <?= $hotline ?></a></p>
            <p class="text-sm mb-1 mt-2">
                <a href="https://maps.app.goo.gl/iyYABcVpbagttr6XA" class="font-semibold text-[#0573FF]" target="_blank">93D Phạm Văn Hai, Phường 3, Tân Bình, TP HCM</a>
            </p>
            <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.2324060568963!2d106.66004807566837!3d10.793503989356353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752932f2007789%3A0x34172244acc6701b!2zOTNkIFBo4bqhbSBWxINuIEhhaSwgUGjGsOG7nW5nIDMsIFTDom4gQsOsbmgsIEjhu5MgQ2jDrSBNaW5oLCBWaWV0bmFt!5e0!3m2!1sen!2s!4v1747658318084!5m2!1sen!2s"
                    width="100%"
                    height="250"
                    style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <p class="text-sm mb-2 mt-4"><a href="tel: 0918638271">📞 0918638271</a></p>
        </div>

        <!-- Services -->
        <div>
            <h4 class="font-bold mb-3">Cầm đồ</h4>
            <?php
            wp_nav_menu([
	            'theme_location' => 'pawn-menu',
	            'container' => 'nav',
	            'container_class' => 'main-nav',
	            'menu_class' => 'menu',
	            'walker' => new Joker_Menu_Footer_Walker(),
            ]);
            ?>
        </div>

        <!-- Support -->
        <div>
            <h4 class="font-bold mb-3">Hỗ trợ</h4>
	        <?php
	        wp_nav_menu([
		        'theme_location' => 'help-menu',
		        'container' => 'nav',
		        'container_class' => 'main-nav',
		        'menu_class' => 'menu',
		        'walker' => new Joker_Menu_Footer_Walker(),
	        ]);
	        ?>
        </div>

        <!-- Info -->
        <div>
            <h4 class="font-bold mb-3">Thông tin khác</h4>
	        <?php
	        wp_nav_menu([
		        'theme_location' => 'privacy-menu',
		        'container' => 'nav',
		        'container_class' => 'main-nav',
		        'menu_class' => 'menu',
                'walker' => new Joker_Menu_Footer_Walker(),
	        ]);
	        ?>
        </div>
    </div>
</footer>
<?php
do_action( 'joker_theme_footer' );
wp_footer();
?>
</body>
</html>
