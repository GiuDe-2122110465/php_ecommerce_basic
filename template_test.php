<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa Hàng Trực Tuyến - E-commerce</title>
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
    <link rel="stylesheet" href="css/style.css">
   
</head>
<body class="bg-secondary-gray font-sans">

    <!-- HEADER (Thanh điều hướng và tìm kiếm) -->
    <header class="bg-white shadow-md sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="#" class="text-2xl font-bold text-primary-blue hover:text-accent-orange transition duration-300">
                    E<span class="text-accent-orange">-</span>SHOP
                </a>
            </div>

            <!-- Menu Điều hướng (Hiển thị trên desktop) -->
            <nav class="hidden md:flex space-x-6">
                <a href="#" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Trang Chủ</a>
                <a href="#" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Sản Phẩm</a>
                <a href="#" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Giới Thiệu</a>
                <a href="#" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Liên Hệ</a>
            </nav>

            <!-- Thanh tìm kiếm và Icon -->
            <div class="flex items-center space-x-4">
                <div class="relative hidden sm:block">
                    <input type="text" placeholder="Tìm kiếm sản phẩm..." class="py-2 pl-4 pr-10 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-primary-blue w-64 text-sm">
                    <!-- Icon tìm kiếm (SVG từ Lucide) -->
                    <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>

                <!-- Icon Giỏ hàng (dành cho mobile/tablet/desktop) -->
                <button class="p-2 rounded-full hover:bg-gray-100 transition duration-150">
                    <!-- Icon Giỏ hàng (Shopping Cart) -->
                    <svg class="h-6 w-6 text-gray-600 hover:text-accent-orange" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.62h9.72a2 2 0 0 0 2-1.62L23 6H6"/></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- NỘI DUNG CHÍNH (Gồm Danh mục và Sản phẩm) -->
    <!-- MAIN CONTENT - HOME PAGE -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- HERO BANNER -->
    <section class="mb-12">
        <div class="relative bg-primary-blue text-white rounded-2xl shadow-xl overflow-hidden">
            <img src="https://placehold.co/1200x400/1e40af/ffffff?text=BIG+SALE+50%25" 
                 class="w-full h-[220px] sm:h-[350px] object-cover opacity-80">

            <div class="absolute top-0 left-0 w-full h-full flex flex-col justify-center px-6 sm:px-12 backdrop-blur-sm">
                <h1 class="text-2xl sm:text-4xl font-bold drop-shadow-md">Khuyến Mãi Đón Xuân</h1>
                <p class="text-sm sm:text-lg mt-2 opacity-90">Giảm giá sốc lên đến 50% cho các sản phẩm HOT 2025</p>
                <a href="#" class="mt-4 w-max bg-accent-orange hover:bg-white hover:text-primary-blue 
                text-white font-semibold px-6 py-2 rounded-full transition">
                    Mua Ngay
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION - SẢN PHẨM HOT -->
    <section class="mb-12">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">🔥 Sản phẩm HOT</h2>
            <a href="#" class="text-primary-blue hover:text-accent-orange font-medium">Xem tất cả →</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Loop Products -->
            <!-- Demo Card -->
            <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">
                <img src="https://placehold.co/400x300/ef4444/ffffff?text=HOT" class="w-full h-40 sm:h-52 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 truncate">Áo Hoodie Unisex</h3>
                    <p class="text-sm text-gray-500">Thời Trang</p>
                    <p class="text-red-600 font-bold text-lg">320.000đ</p>
                    <button class="mt-3 w-full py-1.5 border border-primary-blue text-primary-blue 
                    hover:bg-primary-blue hover:text-white rounded-full text-sm transition">
                        Thêm vào giỏ
                    </button>
                </div>
            </div>

            <!-- copy thêm card sản phẩm của bạn -->
        </div>
    </section>


    <!-- SECTION - BÁN CHẠY -->
    <section class="mb-12">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">🏆 Bán chạy nhất</h2>
            <a href="#" class="text-primary-blue hover:text-accent-orange font-medium">Xem tất cả →</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Card mẫu -->
            <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">
                <img src="https://placehold.co/400x300/4f46e5/ffffff?text=BEST+SELLER" class="w-full h-40 sm:h-52 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 truncate">Laptop Gaming 2024</h3>
                    <p class="text-sm text-gray-500">Laptop</p>
                    <p class="text-red-600 font-bold text-lg">22.500.000đ</p>
                    <button class="mt-3 w-full py-1.5 border border-primary-blue text-primary-blue 
                    hover:bg-primary-blue hover:text-white rounded-full text-sm transition">
                        Thêm vào giỏ
                    </button>
                </div>
            </div>
        </div>
    </section>


    <!-- SECTION - NHIỀU LƯỢT XEM -->
    <section class="mb-12">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">👀 Xem nhiều nhất</h2>
            <a href="#" class="text-primary-blue hover:text-accent-orange font-medium">Xem tất cả →</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">
                <img src="https://placehold.co/400x300/22c55e/ffffff?text=TRENDING" class="w-full h-40 sm:h-52 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 truncate">Giày Sneaker Mới 2025</h3>
                    <p class="text-sm text-gray-500">Thời Trang Nam</p>
                    <p class="text-red-600 font-bold text-lg">1.950.000đ</p>
                    <button class="mt-3 w-full py-1.5 border border-primary-blue text-primary-blue 
                    hover:bg-primary-blue hover:text-white rounded-full text-sm transition">
                        Thêm vào giỏ
                    </button>
                </div>
            </div>
        </div>
    </section>

</main>


    <!-- FOOTER -->
    <footer class="bg-gray-800 text-white mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center">
            <p class="text-sm">&copy; 2025 E-SHOP. Bản quyền thuộc về Cửa Hàng Trực Tuyến. Thiết kế bởi Gemini.</p>
            <div class="mt-3 space-x-4 text-xs">
                <a href="#" class="hover:text-primary-blue">Điều khoản</a>
                <a href="#" class="hover:text-primary-blue">Chính sách bảo mật</a>
                <a href="#" class="hover:text-primary-blue">FAQs</a>
            </div>
        </div>
    </footer>

</body>
</html>