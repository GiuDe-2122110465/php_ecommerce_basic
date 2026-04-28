<?php require_once PATH_TO_AUTH.'auth_check.php'; ?>
<?php require_once __DIR__.'./../../includes/header.php'; ?>


    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 py-10">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- SIDEBAR -->
        <aside class="bg-white p-6 rounded-xl shadow-lg">
            <div class="text-center">

                <!-- Upload + Preview avatar -->
                <label class="cursor-pointer block w-fit mx-auto">
                    <input type="file" id="avatarInput" class="hidden" accept="image/*">
                    <img id="avatarPreview" src="https://placehold.co/120"
                         class="w-28 h-28 rounded-full mx-auto border object-cover">
                </label>

                <h2 class="text-xl font-bold mt-3 text-gray-800">Nguyễn Văn A</h2>
                <p class="text-gray-500 text-sm">Thành viên từ 2025</p>
            </div>

            <ul class="mt-6 space-y-3">
                <li><a class="block p-2 text-gray-600 hover:bg-secondary-gray rounded-lg">Lịch Sử Đơn Hàng</a></li>
                <li><a href="<?php echo BASE_URL ?>user/logout" class="block p-2 text-white-600 rounded-lg bg-primary-red hover:bg-secondary-gray rounded-lg">Đăng Xuất</a></li>
            </ul>
        </aside>

        <!-- PROFILE CONTENT -->
        <div class="lg:col-span-3 space-y-8">

            <!-- THÔNG TIN CƠ BẢN -->
            <section class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Thông Tin Cá Nhân</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-gray-500 text-sm">Tên đăng nhập</label>
                        <input type="text" value="user123" class="mt-1 w-full p-2 border rounded-lg">
                    </div>

                    <div>
                        <label class="text-gray-500 text-sm">Họ và tên</label>
                        <input type="text" value="Nguyễn Văn A" class="mt-1 w-full p-2 border rounded-lg">
                    </div>

                    <div>
                        <label class="text-gray-500 text-sm">Email</label>
                        <input type="email" value="email@example.com" class="mt-1 w-full p-2 border rounded-lg">
                    </div>

                    <div>
                        <label class="text-gray-500 text-sm">Loại tài khoản</label>
                        <input type="text" value="Người dùng" disabled class="mt-1 w-full p-2 bg-gray-100 border rounded-lg">
                    </div>
                </div>

                <button class="mt-4 px-4 py-2 bg-primary-blue text-white rounded-lg hover:bg-blue-800 transition w-fit">
                    Lưu Thay Đổi
                </button>
            </section>

            <!-- ĐỔI MẬT KHẨU - DROPDOWN -->
            <section class="bg-white p-6 rounded-xl shadow-lg">

                <!-- Nút mở dropdown -->
                <button id="togglePassword"
                        class="w-full text-left p-3 bg-secondary-gray rounded-lg font-semibold text-gray-800 hover:bg-gray-300 transition">
                    🔒 Đổi Mật Khẩu
                </button>

                <!-- Nội dung dropdown -->
                <div id="passwordBox" class="mt-4 hidden transition-all">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-gray-500 text-sm">Mật khẩu hiện tại</label>
                            <input type="password" class="mt-1 w-full p-2 border rounded-lg">
                        </div>

                        <div>
                            <label class="text-gray-500 text-sm">Mật khẩu mới</label>
                            <input type="password" class="mt-1 w-full p-2 border rounded-lg">
                        </div>

                        <div>
                            <label class="text-gray-500 text-sm">Nhập lại mật khẩu mới</label>
                            <input type="password" class="mt-1 w-full p-2 border rounded-lg">
                        </div>
                    </div>

                    <button class="mt-4 px-4 py-2 bg-accent-orange text-white rounded-lg hover:bg-orange-600 transition w-fit">
                        Cập Nhật Mật Khẩu
                    </button>

                </div>
            </section>

            <!-- LỊCH SỬ HOẠT ĐỘNG -->
            <section class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Hoạt Động Gần Đây</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                        <tr class="bg-secondary-gray text-gray-700">
                            <th class="px-3 py-2 text-left">Thời gian</th>
                            <th class="px-3 py-2 text-left">Hoạt động</th>
                            <th class="px-3 py-2 text-left">Trạng thái</th>
                        </tr>
                        </thead>

                        <tbody>
                        <tr class="border-b">
                            <td class="px-3 py-2">12-12-2025</td>
                            <td class="px-3 py-2">Cập nhật hồ sơ</td>
                            <td class="px-3 py-2 text-green-600 font-semibold">Thành công</td>
                        </tr>

                        <tr class="border-b">
                            <td class="px-3 py-2">10-12-2025</td>
                            <td class="px-3 py-2">Đổi mật khẩu</td>
                            <td class="px-3 py-2 text-red-600 font-semibold">Thất bại</td>
                        </tr>

                        <tr class="border-b">
                            <td class="px-3 py-2">04-12-2025</td>
                            <td class="px-3 py-2">Đăng nhập</td>
                            <td class="px-3 py-2 text-green-600 font-semibold">Thành công</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>
</main>

<?php require_once __DIR__.'./../../includes/footer.php' ?>
