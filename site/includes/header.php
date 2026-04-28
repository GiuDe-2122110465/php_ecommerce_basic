<?php 
    require_once __DIR__.'/../../config.php';
    require_once LIB_DIR.'/database/pages/model_pages.php';
    require_once PATH_TO_CART . 'count-cart.php';

    $pageModel=new PageModel();
    $pages=$pageModel->getAll();
    $TotalItem=getCartItemCount();

    // echo '<pre>';
    // print_r($pages[0]);
    // echo '<pre>';


?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOPEE</title>
    <!-- Tải Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Cấu hình Tailwind cho font Inter và màu sắc cơ bản -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'primary-blue': '#1e40af', // Màu xanh dương đậm
                        'secondary-gray': '#f3f4f6', // Màu xám nhạt cho nền
                        'accent-orange': '#f97316', // Màu cam nổi bật
                    }
                }
            }
        }
    </script>
   
</head>
<body class="bg-secondary-gray font-sans">

    <!-- HEADER (Thanh điều hướng và tìm kiếm) -->
    <header class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">

    <!-- LOGO -->
    <a href="<?php echo BASE_URL; ?>" class="flex items-center space-x-2">
      <img src="<?php echo PATH_TO_ASSETS . 'img/logo_web.jpg'; ?>" class="h-10 w-auto rounded-lg" alt="Logo">
      <span class="hidden sm:block text-xl font-bold text-primary-blue">SHOPEE</span>
    </a>

    <!-- MENU DESKTOP -->
    <nav class="hidden md:flex items-center space-x-6">

      <a href="<?php echo BASE_URL; ?>" class="text-gray-600 hover:text-primary-blue font-medium transition">Trang Chủ</a>
      <a href="<?php echo BASE_URL.'product'; ?>" class="text-gray-600 hover:text-primary-blue font-medium transition">Sản Phẩm</a>

      <!-- DROPDOWN GIỚI THIỆU -->
      <div class="relative group">
        <span class="cursor-pointer flex items-center gap-1 text-gray-600 font-medium hover:text-primary-blue transition">
          Giới Thiệu
          <svg class="w-4 h-4 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </span>

        <div
          class="absolute left-0 top-full mt-2 w-44 bg-white rounded-lg shadow-lg border
                 opacity-0 invisible group-hover:opacity-100 group-hover:visible
                 transition-all duration-200"
        >
          <?php foreach ($pages as $item) { ?>
            <a href="<?php echo BASE_URL.'info?id='.$item['page_id']; ?>"
               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
              <?php echo $item['title']; ?>
            </a>
          <?php } ?>
        </div>
      </div>

      <a href="#" class="text-gray-600 hover:text-primary-blue font-medium transition">Liên Hệ</a>

    </nav>

    <!-- RIGHT SIDE -->
    <div class="flex items-center space-x-4">

      <!-- SEARCH -->
      <?php require_once 'mod_search.php'; ?>

      <!-- USER -->
      <div class="hidden sm:flex items-center space-x-3">
    <?php if (!empty($_SESSION['user'])): ?>
        <!-- Avatar -->
        <a href="<?php echo BASE_URL ?>user/profile" class="block">
            <img 
                src="<?php echo $_SESSION['user']['avatar'] ?? PATH_TO_ASSETS.'img/default-avatar.jpg'; ?>" 
                alt="Avatar" 
                class="w-10 h-10 rounded-full border-2 border-primary-blue hover:border-accent-orange transition duration-200"
                title="<?php echo $_SESSION['user']['username']; ?>"
            >
        </a>

        <!-- Username -->
        <div class="flex flex-col">
            <span class="font-semibold text-primary-blue"><?php echo $_SESSION['user']['username']; ?></span>
            <a href="<?php echo BASE_URL ?>user/logout" class="text-sm text-red-500 hover:underline">Logout</a>
        </div>

    <?php else: ?>
        <a href="<?php echo BASE_URL ?>user/login"
   class="px-3 py-1.5 rounded-lg bg-accent-orange text-white text-sm hover:bg-primary-blue transition">
    Login
</a>
<a href="<?php echo BASE_URL ?>user/register"
   class="px-3 py-1.5 rounded-lg bg-green-500 text-white text-sm hover:bg-green-700 transition">
    Register
</a>

    <?php endif; ?>
</div>


      <!-- CART -->
      <a href="<?php echo BASE_URL.'cart'; ?>"
         class="relative p-2 rounded-full hover:bg-gray-100 transition">
        <svg class="h-6 w-6 text-gray-600 hover:text-accent-orange"
             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke="currentColor">
          <circle cx="8" cy="21" r="1"/>
          <circle cx="19" cy="21" r="1"/>
          <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.62h9.72a2 2 0 0 0 2-1.62L23 6H6"/>
        </svg>
        <?php if ($TotalItem > 0): ?>
          <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs
                       w-5 h-5 flex items-center justify-center rounded-full">
            <?php echo $TotalItem; ?>
          </span>
        <?php endif; ?>
      </a>
    </div>

  </div>
</header>










 