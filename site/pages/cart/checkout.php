<?php  
    require_once LIB_DIR.'database/order/model_orders.php';
    require_once PATH_TO_CART . 'count-cart.php';

$TotalItem=getCartItemCount();
$total=getCartTotal();

    if(isset($_POST['customer_name']))
    {
        $orderModel= new OrderModel();

        $orderData = [
                        'user_id'=>null,
                        'customer_name'=>$_POST['customer_name'],
                        'address'=>$_POST['address'],
                        'phone'=>$_POST['phone'],
                        'email'=>$_POST['email'],
                        'note'=>$_POST['note']??'',
        ];
        try
        {
            $order_id=$orderModel->CreateOrder($orderData);
            header('location: '.BASE_URL."confirm?order_id=$order_id");
            exit;
        }
        catch (Exception $e)
        {
            echo "lỗi đặt hàng: ".$e->getMessage();
        }
    }
// echo '<pre>';
// print_r($_SESSION['cart']);
// echo '</pre>';

?>


<?php require_once __DIR__.'./../../includes/header.php'; ?>


     <form method="POST" action="checkout">

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- LEFT: CUSTOMER INFO -->
    <div class="lg:col-span-2 space-y-6">

        <!-- THÔNG TIN KHÁCH HÀNG -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold border-b pb-3 mb-4">
                Thông tin giao hàng
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block font-medium mb-1">Họ và tên *</label>
                    <input name="customer_name" required
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary-blue"
                           placeholder="Nguyễn Văn A">
                </div>

                <div>
                    <label class="block font-medium mb-1">Số điện thoại *</label>
                    <input name="phone" required
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary-blue"
                           placeholder="0123 456 789">
                </div>

                <div>
                    <label class="block font-medium mb-1">Email</label>
                    <input type="email" name="email"
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary-blue"
                           placeholder="email@gmail.com">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium mb-1">Địa chỉ nhận hàng *</label>
                    <input name="address" required
                           class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary-blue"
                           placeholder="Số nhà, đường, phường, quận, tỉnh">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium mb-1">Ghi chú</label>
                    <textarea name="note" rows="3"
                              class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-primary-blue"
                              placeholder="Giao giờ hành chính, gọi trước khi giao..."></textarea>
                </div>

            </div>
        </div>

   

    </div>

    <!-- RIGHT: ORDER SUMMARY -->
    <aside class="bg-white p-6 rounded-xl shadow-lg h-fit">
<?php if(!isset($_SESSION['cart'])) echo '<p> Giỏ hàng đang rỗng </p>' ; else {   ?>

        <h2 class="text-xl font-bold border-b pb-3 mb-4">
            Đơn hàng
        </h2>

        <div class="space-y-3">
<?php foreach($_SESSION['cart'] as $key=>$item) {  ?>

            <!-- PHP LOOP CART -->
              
            <div class="flex items-center justify-between gap-4">
    
    <img src="<?php echo $item['image']; ?>" 
         class="w-20 h-20 rounded-lg object-cover flex-shrink-0" />

    <span class="flex-1 font-medium text-gray-800 truncate">
        <?php echo $item['name']; ?>
    </span>

    <span class="w-10 text-center font-semibold text-blue-600">
        x<?php echo $item['quantity']; ?>
    </span>

    <span class="w-28 text-right font-semibold text-red-600">
        <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>₫
    </span>

</div>

            <?php } ?>

            

            <div class="border-t pt-3 flex justify-between font-bold text-lg">
                <span>Tổng cộng</span>
                <span class="text-red-600"><?php echo number_format($total)  ?></span>
            </div>
<?php } ?>
            <!-- hidden fields -->
            <input type="hidden" name="total" value="2250000">

            <button type="submit"
                    class="mt-6 w-full py-3 rounded-full font-semibold text-white
                           bg-gradient-to-r from-orange-500 to-red-500
                           hover:from-orange-600 hover:to-red-600
                           shadow-lg transition">
                Xác nhận đặt hàng
            </button>

        </div>

    </aside>

</div>
</form>


<?php require_once __DIR__.'./../../includes/footer.php' ?>
