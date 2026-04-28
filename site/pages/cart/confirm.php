<?php
    $title = "Danh sách sản phẩm";
ob_start(); // Bắt đầu ghi nội dung vào output buffer
require_once __DIR__ .'/../../../config.php';

?>

<div class="flex justify-center items-center min-h-[60vh]">
    <div class="max-w-lg bg-white p-10 rounded-2xl shadow-xl text-center">

        <!-- Icon -->
        <div class="flex justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <!-- Title -->
        <h1 class="text-3xl font-bold text-green-600 mb-4">
            Đặt hàng thành công!
        </h1>

        <!-- Order ID (nếu có) -->
        <?php if(isset($_GET['order_id'])): ?>
            <p class="text-gray-700 mb-4">
                Mã đơn hàng của bạn: <span class="font-semibold"><?php echo htmlspecialchars($_GET['order_id']); ?></span>
            </p>
        <?php endif; ?>

        <!-- Button về trang chủ -->
        <a href="<?php echo BASE_URL; ?>"
           class="inline-block bg-primary-blue text-white px-6 py-3 rounded-xl text-lg font-medium hover:bg-accent-orange transition">
            Về trang chủ
        </a>

    </div>
</div>
<?php
$content = ob_get_clean(); // Lấy nội dung từ output buffer
// Gọi layout chính và chèn nội dung vào
include_once(LAYOUTS_DIR."/layout2.php");
?>
