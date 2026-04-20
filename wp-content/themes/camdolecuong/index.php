<?php
/**
 * @author LiemLe<le.buu.liem@gmail.com>
 * @copyright LiemLe
 */
?>
<?php get_header(); ?>

<main class="wp-block-group">
	<?php
	$bannerImage = Redux::get_option( 'joker_theme_options', 'home-banner' );
	?>
	<section class="text-center">
		<img src="<?= $bannerImage['url'] ?>" alt="banner" class="inline-block" />
	</section>
    <section class="bg-white py-16 px-4">
        <div class="container mx-auto text-center">
            <!-- Title + Subtitle -->
            <h2 class="text-2xl md:text-3xl font-semibold text-red-600 mb-2">
                Cung cấp giải pháp Cầm Đồ uy tín, định giá cao, lãi suất thấp, linh động theo ngày, không làm tròn theo tuần, theo tháng.
            </h2>
            <p class="text-gray-700 font-medium mb-6">
                Thái độ nhiệt tình, thân thiện.
                <span class="font-bold">Thủ tục nhanh gọn, 5-10 phút là có tiền</span>
            </p>
            <!-- Guarantee -->
            <h3 class="text-xl md:text-2xl font-semibold text-red-600 mt-10 mb-1">
                Tài sản được bảo quản vẹn nguyên, niêm phong kỹ càng
            </h3>
            <p class="text-gray-700 mb-10">Bảo hiểm 100% Giá trị tài sản</p>
        </div>
    </section>
    <section class="container bg-white py-16 px-4">
        <!-- Asset Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            <!-- Each card -->
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <a href="<?= home_url() ?>/cam-dien-thoai/">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/iphone-16-promax.jpg" class="h-20 mb-2" alt="Cầm điện thoại" />
                </a>
                <p class="font-medium">
                    <a href="<?= home_url() ?>/cam-dien-thoai/">Cầm điện thoại iphone, Samsung, Oppo, Xiaomi, Google Pixel....</a>
                </p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <a href="<?= home_url() ?>/cam-may-tinh/">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/macbook-pro-2024.jpeg" class="h-20 mb-2" alt="Cầm máy tính" />
                </a>
                <p class="font-medium">
                    <a href="<?= home_url() ?>/cam-may-tinh/">Cầm máy tính, laptop, macbook, thùng máy tính, gaming, máy chủ...</a>
                </p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <a href="<?= home_url() ?>/cam-xe-may/">
                    <img src="https://vietmoney.vn/wp-content/uploads/2024/09/image-24.png" class="h-20 mb-2" alt="Cầm xe máy" />
                </a>
                <p class="font-medium">
                    <a href="<?= home_url() ?>/cam-xe-may/">Cầm xe máy biển số tỉnh, thành phố, xe trả góp</a>
                </p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <a href="<?= home_url() ?>/cam-o-to/">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/xe-canival-2025.png" class="h-20 mb-2" alt="Cầm ô tô" />
                </a>
                <p class="font-medium">
                    <a href="<?= home_url() ?>/cam-o-to/">Cầm ô tô chính chủ, biển số tỉnh, thành phố, ô tô trả góp</a>
                </p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <img src="https://vietmoney.vn/wp-content/uploads/2024/09/image-27.png" class="h-20 mb-2" alt="Cầm máy tính bảng" />
                <p class="font-medium">Cầm Ipad, Tablet</p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <a href="<?= home_url() ?>/cam-may-anh/">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/may-anh-cannon.jpeg" class="h-20 mb-2" alt="Cầm máy ảnh" />
                </a>
                <p class="font-medium">
                    <a href="<?= home_url() ?>/cam-may-anh/">Cầm máy ảnh cơ Nikkon, Cannon, Sony...</a>
                </p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <a href="<?= home_url() ?>/cam-dong-ho/">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cam-dong-ho-thong-minh.webp" class="h-20 mb-2" alt="Cầm đồng hồ" />
                </a>
                <p class="font-medium">
                    <a href="<?= home_url() ?>/cam-dong-ho/">Cầm đồng hồ thông minh Apple Watch, Samsung Watch...</a>
                </p>
            </div>
            <div class="bg-gray-100 rounded-lg p-4 flex flex-col items-center text-center">
                <img class="w-[100px]" src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-ky-gui-nha-dat.png" alt="Ký gửi nhà đất">
                <p class="font-medium">Ký gửi nhà đất TP HCM và các tỉnh lân cận</p>
            </div>
        </div>
    </section>
    <section class="bg-white py-16 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <!-- Section Heading -->
            <h2 class="text-2xl md:text-3xl font-bold text-red-600 mb-2">
                Thủ tục nhanh chóng
            </h2>
            <p class="text-gray-700 mb-10">
                Điều khoản Hợp đồng rõ ràng, Chi phí vay minh bạch tính theo ngày, không làm tròn theo tuần, theo tháng hoặc bất cứ phụ phí nào.
            </p>

            <!-- Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <!-- Step 1 -->
                <div class="bg-gray-100 rounded-lg p-6 text-center">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-baby-three-1.png" alt="Bước 1" class="h-32 mx-auto mb-4">
                    <h3 class="font-bold text-red-600 text-lg mb-2">Bước 1</h3>
                    <p class="text-sm text-gray-700">
                        Quý khách liên hệ Zalo hoặc gọi vào <span class="font-semibold text-primary">0901999989</span>, nhận hỗ trợ định giá và tư vấn từ chủ cửa hàng cầm đồ <span class="font-semibold text-primary">Lê Cường</span>.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="bg-gray-100 rounded-lg p-6 text-center">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-baby-three-2.png" alt="Bước 2" class="h-32 mx-auto mb-4">
                    <h3 class="font-bold text-red-600 text-lg mb-2">Bước 2</h3>
                    <p class="text-sm text-gray-700">
                        Đem tài sản tới: <a href="https://maps.app.goo.gl/x7KEQRLQs3fN2Fyc8" class="font-semibold text-[#0573FF]" target="_blank">194 Đồng Đen, Phường 14, Quận Tân Bình</a> hoặc <a href="https://maps.app.goo.gl/iyYABcVpbagttr6XA" class="font-semibold text-[#0573FF]" target="_blank">93D Phạm Văn Hai, Phường 3, Quận Tân Bình</a> và ký kết hợp đồng cầm đồ. Đồ điện tử sẽ được niêm phong, xe máy và ô tô được bảo quản tại nhà hoặc kho là hầm B1.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="bg-gray-100 rounded-lg p-6 text-center">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-baby-three-3.png" alt="Bước 3" class="h-32 mx-auto mb-4">
                    <h3 class="font-bold text-red-600 text-lg mb-2">Bước 3</h3>
                    <p class="text-sm text-gray-700">
                        Đến hạn đóng lãi, quý khách thanh toán lãi. Quý khách có thể thanh toán hợp đồng và nhận lại tài sản bất kỳ thời điểm nào.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
