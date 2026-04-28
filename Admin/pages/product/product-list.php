<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR.'database/product/model_product.php';


$productModel=new ProductModel();
$filter=[];
if (isset($_GET['search']))  $filter['search']=$_GET['search'];
if (isset($_GET['min_price']))  $filter['min_price']=$_GET['min_price'];
if (isset($_GET['max_price']))  $filter['max_price']=$_GET['max_price'];


$products =$productModel->getAll($filter,-1,0,-1,0);
// echo '<pre>';
// print_r($products[0]);
// echo '</pre>';

    ob_start();
?>
<div>
<?php 
  if(isset($_SESSION['msg']))
  {
    echo $_SESSION['msg'];
  }
?>

</div>
<div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with minimal features & hover style</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                  <tr>
                    <th>STT</th>
                    <th>Product name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                <?php $i=1 ;?>
                <?php foreach($products as $item) { ?>
                  <tr>
                    <td><?php echo htmlspecialchars($item['product_id'])  ?></td>
                    <td><?php echo htmlspecialchars($item['product_name']) ?></td>
                    <td><?php echo $item['price']; ?></td>
                    <td style="width:100px; height:100px;">
                        <img src="<?php echo PATH_TO_IMAGES.$item['image']; ?>" 
                            alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                            style="width:100px; height:100px; object-fit:cover;">
                    </td>

                    <td>
                      <?php if($item['status']==1) : ?>
                            
                            <a href="<?php echo BASE_URL.'admin/product/toggle-status?product_id='.$item['product_id'].'&status=1' ?>"><i class="fas fa-eye"></i>  </a>
                      <?php else: ?>
                            <a href="<?php echo BASE_URL.'admin/product/toggle-status?product_id='.$item['product_id'].'&status=0' ?>"><i class="fas fa-eye-slash"></i>  </a>

                      <?php endif; ?>
                    </td>
                    <td>    
                            <a href="<?php echo BASE_URL.'admin/product/detail?product_id='.$item['product_id']; ?>">
                             <i class="fas fa-folder-open btn btn-info"></i>
                            </a>
                            
                            <a href="<?php echo BASE_URL.'admin/product/edit?product_id='.$item['product_id']; ?>">
                             <i class="fas fa-edit btn btn-warning mx-1"></i>
                            </a>

                            <a href="<?php echo BASE_URL.'admin/product/delete?product_id='.$item['product_id']; ?>">
                              <i class="fas fa-trash-alt btn btn-danger"></i>
                            </a>

                            <a href="<?php echo BASE_URL.'admin/product/detail?product_id='.$item['product_id']; ?>">
                              <i class="fas fa-window-close btn btn-danger mx-1"></i>
                            </a>


                            
                            
                            
                    </td>
                  </tr>
                  <?php $i++;} ?>
                </table>
              </div>
              <!-- /.card-body -->
            </div>

            <?php 
            $title="Product list";
                $content=ob_get_clean();
                require ADMIN_LAYOUTS_DIR.'/layout1.php';
            ?>