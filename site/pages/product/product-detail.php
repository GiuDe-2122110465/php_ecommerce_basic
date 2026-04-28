<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR.'database/product/model_product.php';

$productModel=new ProductModel();

//lấy alias 
$alias = isset($_GET['product']) ? $_GET['product'] : null;
if(!$alias)
{
    die("không tìm thấy sản phẩm");
}

$products =$productModel->getByAlias($alias);
if (!$products)
{
    die('sản phẩm không tồn tại');
}
// echo '<pre>';
// print_r($products);
// echo '</pre>';
$showSidebar = false; 
// Thiết lập tiêu đề và nội dung cho trang này
$title = "Danh sách sản phẩm";

ob_start(); // Bắt đầu ghi nội dung vào output buffer
?>


                       
<div class="md:col-span-9 lg:col-span-9">
     <!-- detail -->
                         <!-- CỘT BÊN PHẢI: PRODUCT DETAIL -->
                          <?php  
                            if(isset($_SESSION['message']))
                            {
                                echo '<div>';
                                echo $_SESSION['message'];
                                echo '</div>';

                                unset($_SESSION['message']);
                                unset($_SESSION['message_type']);

                            }
                          ?>
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php ?>
            <!-- Ảnh sản phẩm -->
            <div class="flex justify-center items-center">
                    <img src="<?php echo PATH_TO_IMAGES.$products['image']; ?>" 
                    alt="<?php echo $products['product_name'];?>" 
                    class="max-w-full max-h-[400px] object-contain rounded-lg">
            </div>

            
            <!-- Thông tin sản phẩm -->
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-4"><?php echo $products['product_name']; ?></h1>
                <p class="text-gray-500 mb-2">Thời Trang Nam</p>
                <p class="text-2xl font-bold text-red-600 mb-4"><?php echo number_format( $products['price']) ?></p>
                <p class="text-gray-700 mb-6">
                    <?php echo htmlspecialchars($products['detail']); ?>
                </p>
                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-4 py-2 text-sm rounded-full">
                    <a href="<?php echo "addcart?id=".$products['product_id']."&product_name=".$products['product_name']."&price=".$products['price']."&image=".PATH_TO_IMAGES.$products['image']; ?>">Thêm vào giỏ</a>
                </button>
            </div>

        </div>
    </div>
</div>

                         <!-- detail -->
            
    </main>

    <!-- FOOTER -->
<?php
$content = ob_get_clean(); // Lấy nội dung từ output buffer
// Gọi layout chính và chèn nội dung vào
include_once(LAYOUTS_DIR . "/layout1.php");
?>
