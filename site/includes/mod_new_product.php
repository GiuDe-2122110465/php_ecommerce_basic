<?php
require_once __DIR__ . '/../../config.php';
require_once LIB_DIR . 'database/product/model_product.php';

$productModel = new ProductModel();
$products = $productModel->getNewProduct([], 1, 0, 4);
?>

<section class="mb-12">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-800">🏆 Sản phẩm mới nhất</h2>
        <a href="#" class="text-primary-blue hover:text-accent-orange font-medium">
            Xem tất cả →
        </a>
    </div>

    <!-- GRID GIỐNG PAGE 2 -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">

        <?php foreach($products as $item){ ?>
        <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">

            <!-- IMAGE -->
            <a href='<?php echo BASE_URL.'detail?product='.$item['alias']; ?>'>
                <img src="<?php echo PATH_TO_IMAGES.$item['image']; ?>" class="w-full h-40 sm:h-52 object-cover" alt="<?php echo $item['product_name']; ?>">
            </a>

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 truncate">
                    <?php echo $item['product_name']; ?>
                </h3>

                <p class="text-sm text-gray-500">Laptop</p>

                <p class="text-red-600 font-bold text-lg">
                    <?php echo number_format($item['price']); ?>đ
                </p>

                <button class="mt-3 w-full py-1.5 border border-primary-blue text-primary-blue 
                    hover:bg-primary-blue hover:text-white rounded-full text-sm transition">
                     <a href="<?php echo "addcart?id=".$item['product_id']."&product_name=".$item['product_name']."&price=".$item['price']."&image=".PATH_TO_IMAGES.$item['image']; ?>">Thêm vào giỏ</a>
                   
                </button>
            </div>

        </div>
        <?php } ?>

    </div>
</section>
