<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR.'database/product/model_product.php';


$productModel=new ProductModel();
$filter=[];
if (isset($_GET['search']))  $filter['search']=$_GET['search'];
if (isset($_GET['min_price']))  $filter['min_price']=$_GET['min_price'];
if (isset($_GET['max_price']))  $filter['max_price']=$_GET['max_price'];


$products =$productModel->getAll($filter,-1,1,-1,0);
// echo '<pre>';
// print_r($products[0]);
// echo '</pre>';

    ob_start();
?>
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
                        <img src="<?php echo BASE_URL.$item['image']; ?>" 
                            alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                            style="width:100px; height:100px; object-fit:cover;">
                    </td>

                    <td>
                      <?php if($item['status']==1) : ?>
                            <i class="fas fa-eye"></i>  
                      <?php else: ?>
                            <i class="fas fa-eye-slash"></i>  
                      <?php endif; ?>
                    </td>
                    <td>    
                          
                            <a href="<?php echo BASE_URL.'admin/product/remove?product_id='.$item['product_id']; ?>">
                                <i class="fas fa-window-close btn btn-danger mx-1"></i>
                            </a>
                            <a href="<?php echo BASE_URL.'admin/product/restore?product_id='.$item['product_id']; ?>">
                                <button class="btn btn-info">
                                    <i class="fas fa-undo"></i>
                                </button>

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