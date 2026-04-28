<?php 
    require_once __DIR__.'/../../config.php';
    require_once LIB_DIR.'/database/categories/model_categories.php';
    $categoryModel = new CategoryModel();
    $categories=$categoryModel->getAll();

    if($categories):
    
?>


                <aside class="bg-white p-6 rounded-xl shadow-lg">
                    <h2 class="text-xl font-bold text-gray-800 border-b pb-3 mb-4 flex items-center">
                        <!-- Icon List -->
                        <svg class="w-5 h-5 mr-2 text-primary-blue" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        Danh Mục
                    </h2>
                    <ul class="space-y-3 category-list max-h-96 overflow-y-auto">
                        <?php foreach ($categories as $key ){ ?>
                        <li><a href="<?php echo BASE_URL."product?cat=".$key['cat_id']; ?>" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150"><?php echo $key['cat_name'];?></a></li>
                       <?php } ?>
                    </ul>
                </aside>
                <?php  else: ?>
                    <p>không có danh mục nào </p>
                <?php endif ?>
