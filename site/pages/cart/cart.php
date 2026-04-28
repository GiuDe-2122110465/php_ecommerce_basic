<?php
require_once PATH_TO_CART . 'count-cart.php';

$TotalItem = getCartItemCount();
$total = getCartTotal();

$title = "Giỏ Hàng";
ob_start();
?>

<?php if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
    <div class="flex justify-center items-center min-h-[60vh]">
        <p class="text-xl text-gray-700 font-semibold">Giỏ hàng của bạn đang trống</p>
    </div>
<?php else: ?>
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Giỏ Hàng Của Bạn</h1>

    <?php if(isset($_SESSION['message'])): ?>
        <div class="mb-4 p-3 rounded bg-green-100 text-green-700">
            <?php echo $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- LIST SẢN PHẨM -->
        <div class="lg:col-span-2 space-y-6">
            <?php $i=1; foreach($_SESSION['cart'] as $key => $item): ?>
            <form action="<?php echo BASE_URL ?>update-cart" method="post" class="bg-white p-4 shadow rounded-xl flex flex-col md:flex-row items-center gap-4">
                <input type="hidden" name="product_id" value="<?php echo $key ?>">

                <div class="text-gray-500 font-semibold"><?php echo $i++; ?></div>

                <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" 
                     class="w-28 h-28 object-cover rounded-lg">

                <div class="flex-1 flex flex-col md:flex-row md:justify-between items-start md:items-center w-full">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800"><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="text-red-600 font-bold text-xl mt-1"><?php echo number_format($item['price'], 0, ',', '.'); ?>₫</p>
                        <div class="mt-2 flex items-center space-x-2">
                            <label for="quantity-<?php echo $key; ?>" class="text-sm">Số lượng:</label>
                            <input type="number" id="quantity-<?php echo $key; ?>" name="quantity" value="<?php echo $item['quantity']; ?>"
                                   min="1" max="20" class="w-20 text-center border rounded px-2 py-1">
                        </div>
                    </div>

                    <div class="flex flex-col md:items-end mt-4 md:mt-0 space-y-2">
                        <input type="submit" value="Cập nhật"
                               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition cursor-pointer">
                        <a href="del-cart?id=<?php echo $key; ?>"
                           class="text-red-600 hover:text-red-800 text-sm font-medium">
                            Xóa
                        </a>
                    </div>
                </div>
            </form>
            <?php endforeach; ?>
        </div>

        <!-- SUMMARY -->
        <aside class="bg-white p-6 rounded-xl shadow-lg h-fit">
            <h2 class="text-xl font-bold border-b pb-3 mb-4">Thông Tin Đơn Hàng</h2>
            <div class="space-y-3 text-gray-700">
                <div class="flex justify-between"><span>Tạm tính</span><span><?php echo number_format($total, 0, ',', '.'); ?>₫</span></div>
                <div class="flex justify-between"><span>Phí vận chuyển</span><span>Miễn phí</span></div>
                <div class="flex justify-between"><span>Tổng sản phẩm</span><span><?php echo $TotalItem; ?></span></div>
                <hr>
                <div class="flex justify-between font-bold text-lg text-gray-800">
                    <span>Tổng cộng</span><span><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                <a href="<?php echo BASE_URL ?>" 
                   class="block w-full text-center py-3 border border-blue-600 text-blue-600 font-semibold rounded-full hover:bg-blue-600 hover:text-white transition">
                    Tiếp tục mua hàng
                </a>
                <a href="<?php echo BASE_URL ?>checkout"
                   class="block w-full text-center py-3 bg-orange-500 text-white font-semibold rounded-full shadow hover:bg-orange-600 transition">
                    Thanh toán
                </a>
            </div>
        </aside>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout2.php");
?>
