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
    <main class="main-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            
            <!-- CỘT BÊN TRÁI: DANH MỤC SẢN PHẨM -->
            <div class="md:col-span-3 lg:col-span-3">
                <aside class="bg-white p-6 rounded-xl shadow-lg">
                    <h2 class="text-xl font-bold text-gray-800 border-b pb-3 mb-4 flex items-center">
                        <!-- Icon List -->
                        <svg class="w-5 h-5 mr-2 text-primary-blue" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        Danh Mục
                    </h2>
                    <ul class="space-y-3 category-list max-h-96 overflow-y-auto">
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Điện Thoại & Phụ Kiện</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Laptop & Máy Tính Bảng</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150 font-semibold text-primary-blue bg-secondary-gray">Thời Trang Nam</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Thời Trang Nữ</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Đồ Gia Dụng</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Sách & Văn Phòng Phẩm</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Mỹ Phẩm & Làm Đẹp</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Đồ Chơi & Mẹ Bé</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Ô Tô & Xe Máy</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Thiết Bị Điện Tử</a></li>
                        <li><a href="#" class="block p-2 text-gray-600 hover:bg-secondary-gray hover:text-primary-blue rounded-lg transition duration-150">Nội Thất</a></li>
                    </ul>
                </aside>
            </div>

            <!-- CỘT BÊN PHẢI: KHU VỰC SẢN PHẨM -->
            <div class="md:col-span-9 lg:col-span-9">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">Sản Phẩm Nổi Bật</h1>
                
                <!-- Lưới Sản Phẩm -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    
                    <!-- PRODUCT CARD 1 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/1e40af/ffffff?text=Product+1" alt="Áo Sơ Mi Cao Cấp" class="w-full h-32 sm:h-48 object-cover">
                            <span class="absolute top-2 right-2 bg-accent-orange text-white text-xs font-semibold px-2 py-1 rounded-full">HOT</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Áo Sơ Mi Cao Cấp Dáng Slim Fit">Áo Sơ Mi Cao Cấp</h3>
                            <p class="text-gray-500 text-xs mb-2">Thời Trang Nam</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">450.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 2 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/34d399/1f2937?text=Product+2" alt="Tai Nghe Bluetooth X9" class="w-full h-32 sm:h-48 object-cover">
                            <span class="absolute top-2 right-2 bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded-full">NEW</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Tai Nghe Bluetooth Chống Ồn X9 Pro Max">Tai Nghe Bluetooth X9</h3>
                            <p class="text-gray-500 text-xs mb-2">Thiết Bị Điện Tử</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">1.250.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 3 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/9333ea/ffffff?text=Product+3" alt="Túi Xách Da Nữ" class="w-full h-32 sm:h-48 object-cover">
                            <span class="absolute top-2 right-2 bg-gray-700 text-white text-xs font-semibold px-2 py-1 rounded-full">SALE</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Túi Xách Da Cao Cấp Cho Nữ Sang Trọng">Túi Xách Da Nữ</h3>
                            <p class="text-gray-500 text-xs mb-2">Thời Trang Nữ</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">890.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 4 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/f59e0b/1f2937?text=Product+4" alt="Máy Hút Bụi Robot" class="w-full h-32 sm:h-48 object-cover">
                            <!-- Không có tag khuyến mãi -->
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Máy Hút Bụi Robot Tự Động Cao Cấp">Máy Hút Bụi Robot</h3>
                            <p class="text-gray-500 text-xs mb-2">Đồ Gia Dụng</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">5.490.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 5 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/ef4444/ffffff?text=Product+5" alt="Giày Thể Thao Đa Năng" class="w-full h-32 sm:h-48 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Giày Thể Thao Đa Năng Air Boost 2000">Giày Thể Thao Đa Năng</h3>
                            <p class="text-gray-500 text-xs mb-2">Thời Trang Nam</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">1.800.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 6 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/4f46e5/ffffff?text=Product+6" alt="Sách Tự Lực Cánh Sinh" class="w-full h-32 sm:h-48 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Sách Tự Lực Cánh Sinh - Bí Quyết Thành Công">Sách Tự Lực Cánh Sinh</h3>
                            <p class="text-gray-500 text-xs mb-2">Sách & VPP</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">120.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PRODUCT CARD 7 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/db2777/ffffff?text=Product+7" alt="Kem Dưỡng Ẩm" class="w-full h-32 sm:h-48 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Kem Dưỡng Ẩm Da Cao Cấp 24H">Kem Dưỡng Ẩm</h3>
                            <p class="text-gray-500 text-xs mb-2">Mỹ Phẩm & Làm Đẹp</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">350.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PRODUCT CARD 8 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="relative">
                            <!-- Placeholder Image -->
                            <img src="https://placehold.co/600x400/94a3b8/1f2937?text=Product+8" alt="Laptop Gaming Ultralight" class="w-full h-32 sm:h-48 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate mb-1" title="Laptop Gaming Ultralight 2024">Laptop Gaming Ultralight</h3>
                            <p class="text-gray-500 text-xs mb-2">Laptop & Máy Tính Bảng</p>
                            <p class="text-lg sm:text-xl font-bold text-red-600">22.990.000đ</p>
                            <div class="mt-3 flex justify-between items-center">
                                <button class="text-primary-blue hover:text-white border border-primary-blue hover:bg-primary-blue transition duration-300 px-2 sm:px-3 py-1 text-xs sm:text-sm rounded-full w-full">
                                    Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Phân Trang -->
                <div class="mt-8 flex justify-center space-x-2">
                    <button class="px-4 py-2 text-gray-500 hover:text-primary-blue rounded-full">Trước</button>
                    <button class="px-4 py-2 bg-primary-blue text-white font-semibold rounded-full shadow-md">1</button>
                    <button class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-full">2</button>
                    <button class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-full">3</button>
                    <button class="px-4 py-2 text-gray-500 hover:text-primary-blue rounded-full">Sau</button>
                </div>

            </div>
        </div>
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