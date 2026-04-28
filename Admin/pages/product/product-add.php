<?php
require_once __DIR__.'/../../../config.php';
require_once LIB_DIR.'/database/categories/model_categories.php';
require_once LIB_DIR.'/database/brand/model_brand.php';    
require_once LIB_DIR.'/database/product/model_product.php';
require_once LIB_DIR.'/upload.php';

$categoryModel = new CategoryModel();
$categories = $categoryModel->getAll();

$brandObj = new BrandModel();         // sửa tránh ghi đè tên biến
$brands = $brandObj->getAll();

//------------------- XỬ LÝ SUBMIT -----------------------
$productModel = new ProductModel();
$message ='';

if($_SERVER['REQUEST_METHOD']==='POST') {

    try {
        $uploadResult=uploadImage('image');
        if($uploadResult['status']==='error')
        {
            throw new Exception($uploadResult['message']);
        }
        $uploadedFileName = $uploadResult['filename'];
        $data=[
            'product_name'=> trim($_POST['product_name'] ?? ''),
            'alias'=> $_POST['alias'] ?? '',
            'cat_id'=> $_POST['cat_id'] ?? '',
            'brand_id'=> $_POST['brand_id'] ?? '',
            'price'=> $_POST['price'] ?? 0,
            'sale_price'=> $_POST['sale_price'] ?? 0,
            'detail'=> $_POST['detail'] ?? '',
            'summary'=> $_POST['summary'] ?? '',
            'image'=> $uploadedFileName,     // ✔ Gán ảnh upload vào DB
            'tag'=> $_POST['tag'] ?? '',
            'view'=> $_POST['view'] ?? 0,
            'status'=> $_POST['status'] ?? 1,
            'trash'=> $_POST['trash'] ?? 0,
            'launch_date'=> $_POST['launch_date'] ?? null
        ];


        $newId = $productModel->add($data);
        $message = "Thêm sản phẩm thành công! ID= $newId";
    } catch(Exception $e) {
        $message = "Error: ".nl2br($e->getMessage());
    }
}

$title="Dashboard";
ob_start(); 
?>

<div class="alert"><?php echo $message; ?></div>

<div class="card-header">
    <h3 class="card-title-primary card-info">Thông tin sản phẩm</h3>
</div>

<form action="" method="POST" enctype="multipart/form-data">  <!-- sửa action -->
<div class="card-body">

<!-- Tên -->
<div class="form-group">
    <label for="product_name">Tên sản phẩm</label>
    <input type="text" class="form-control" id="product_name" name="product_name" required>
</div>

<!-- Alias -->
<div class="form-group">
    <label for="alias">Alias (Slug)</label>
    <input type="text" class="form-control" id="alias" name="alias" >
</div>

<!-- Danh mục / thương hiệu -->
<div class="row">
    <div class="col-md-6">
        <label>Danh mục</label>
        <select class="form-control" name="cat_id" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach($categories as $key) { ?>
                <option value="<?= $key['cat_id'] ?>"><?= $key['cat_name'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-6">
        <label>Thương hiệu</label>
        <select class="form-control" name="brand_id" required>
            <option value="">-- Chọn thương hiệu --</option>
            <?php foreach($brands as $key) { ?>
                <option value="<?= $key['brand_id'] ?>"><?= $key['brand_name'] ?></option>
            <?php } ?>
        </select>
    </div>
</div>

<!-- Chi tiết -->
<div class="form-group">
    <label for="detail">Chi tiết sản phẩm</label>
    <textarea class="form-control" name="detail" rows="4"></textarea>
</div>

<!-- Giá -->
<div class="row">
    <div class="col-md-6">
        <label>Giá gốc</label>
        <input type="number" class="form-control" name="price" step="0.01" required>
    </div>
    <div class="col-md-6">
        <label>Giá KM</label>
        <input type="number" class="form-control" name="sale_price" step="0.01">
    </div>
</div>

<!-- Tóm tắt -->
<div class="form-group">
    <label>Tóm tắt</label>
    <input type="text" class="form-control" name="summary">
</div>

<!-- Ảnh -->
<div class="form-group">
    <label for="image">Ảnh sản phẩm</label>
    <input type="file" class="form-control-life" name="image" id="imageInput">
</div>




<!-- Khung xem trước -->


<!-- Tag -->
<div class="form-group">
    <label>Tag</label>
    <input type="text" class="form-control" name="tag" placeholder="hot, sale, new">
</div>

<!-- View - Status - Trash -->
<div class="row">
    <div class="col-md-4">
        <label>Lượt xem</label>
        <input type="number" class="form-control" name="view" value="0">
    </div>

    <div class="col-md-4">
        <label>Trạng thái</label>
        <select class="form-control" name="status">
            <option value="1" selected>Hiển thị</option>
            <option value="0">Ẩn</option>
        </select>
    </div>

    <div class="col-md-4">
        <label>Rác?</label>
        <select class="form-control" name="trash">
            <option value="0" selected>No</option>
            <option value="1">Yes</option>
        </select>
    </div>
</div>

<!-- Ngày -->
<div class="form-group">
    <label>Ngày ra mắt</label>
    <input type="datetime-local" class="form-control" name="launch_date">
</div>

</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
</div>
</form>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR.'/layout1.php';
?>
