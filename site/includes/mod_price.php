<div class="filter-box max-w-xl mx-auto bg-white shadow-md rounded-xl p-6 my-5">
    <h3 class="text-xl font-semibold mb-4 text-gray-700">Bộ lọc sản phẩm</h3>

    <form action="<?php echo BASE_URL . 'product'; ?>" method="get" class="grid grid-cols-1 gap-4">

        <div>
            <label for="search" class="block text-sm font-medium text-gray-600">Từ khóa</label>
            <input type="text" id="search" name="search" value="<?php if(isset($_GET['search'])) echo htmlspecialchars($_GET['search']) ?>"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                placeholder="Nhập tên sản phẩm...">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="price-form" class="block text-sm font-medium text-gray-600">Giá từ</label>
                <input type="number" id="price-form" name="min_price" 
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                    placeholder="0" value="<?php if(isset($_GET['min_price'])) echo htmlspecialchars( $_GET['min_price']) ?>">
            </div>

            <div>
                <label for="price-to" class="block text-sm font-medium text-gray-600">Đến</label>
                <input type="number" id="price-to" name="max_price"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                    placeholder="10000000" value="<?php if(isset($_GET['max_price'])) echo htmlspecialchars( $_GET['max_price']) ?>">
            </div>
        </div>

        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition">
            Lọc sản phẩm
        </button>
    </form>
</div>
