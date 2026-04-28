
<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR.'database/product/model_product.php';
require_once LIB_DIR.'database/pages/paging.php';


$productModel=new ProductModel();
$filter=[];
if (isset($_GET['cat']))  $filter['cat_id']=$_GET['cat'];
if (isset($_GET['search']))  $filter['search']=$_GET['search'];
if (isset($_GET['min_price']))  $filter['min_price']=$_GET['min_price'];
if (isset($_GET['max_price']))  $filter['max_price']=$_GET['max_price'];
$currentPage=isset($_GET['page']) ?  $_GET['page']:1;
$limit = LIMIT;
$offset=($currentPage - 1) * LIMIT;


$products =$productModel->getAll($filter,1,0,LIMIT,$offset);
// echo '<pre>';
// print_r($products[0]);
// echo '</pre>';
$TotalItem=$productModel->getCount($filter,1,0);
unset($_GET['page']);
$queryString=http_build_query($_GET);
$basePath=BASE_URL."product?".$queryString;
$page=paging($TotalItem,$basePath,$currentPage);

// Thiết lập tiêu đề và nội dung cho trang này
$title = "Danh sách sản phẩm";
ob_start(); // Bắt đầu ghi nội dung vào output buffer
?>
            <!-- CỘT BÊN PHẢI: KHU VỰC SẢN PHẨM -->
            <div class="md:col-span-9 lg:col-span-9">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">Sản Phẩm Nổi Bật</h1>
                
                <!-- Lưới Sản Phẩm -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php if($products): ?>
                        <?php foreach($products as $key) {  ?>
                    <!-- PRODUCT CARD 1 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                           <a href='<?php echo BASE_URL.'detail?product='.$key['alias']; ?>'> <img src="<?php echo PATH_TO_IMAGES.$key['image'];?>" alt="<?php echo $key['product_name']; ?>" class="w-full h-32 sm:h-48 object-cover"></a> 
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Áo Sơ Mi Cao Cấp Dáng Slim Fit"><?php echo $key['product_name'] ?></h3>
                            <p class="text-gray-500 text-xs mb-2">Thời Trang Nam</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600"><?php echo number_format($key['price']) ;?></p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    <a href="<?php echo "addcart?id=".$key['product_id']."&product_name=".$key['product_name']."&price=".$key['price']."&image=".PATH_TO_IMAGES.$key['image']; ?>">Thêm vào giỏ</a>
                                </button>
                            </div>
                        </div>
                    </div>

                    <?php }else : ?>
                        <h2>không tìm thấy sản Phẩm</h2>
                    <?php endif; ?>
                    
                    
                    <!-- PRODUCT CARD 8 -->
                    
                </div>

                <?php echo $page; ?>
                <!-- Phân Trang
                <div class="mt-8 flex justify-center space-x-2">
                    <button class="px-4 py-2 text-gray-500 hover:text-primary-blue rounded-full">Trước</button>
                    <button class="px-4 py-2 bg-primary-blue text-white font-semibold rounded-full shadow-md">1</button>
                    <button class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-full">2</button>
                    <button class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-full">3</button>
                    <button class="px-4 py-2 text-gray-500 hover:text-primary-blue rounded-full">Sau</button>
                </div> -->

            </div>
        

<?php
$content = ob_get_clean(); // Lấy nội dung từ output buffer
// Gọi layout chính và chèn nội dung vào
include_once(LAYOUTS_DIR . "/layout1.php");
?>
