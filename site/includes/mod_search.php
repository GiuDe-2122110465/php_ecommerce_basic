<form class="search-bar" method="get" action="<?php echo BASE_URL.'product'; ?>">
    <div class="relative hidden sm:block">
        <input 
            type="text" 
            name="search" 
            placeholder="Tìm kiếm sản phẩm..." 
            class="py-2 pl-4 pr-10 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-primary-blue w-64 text-sm"
        >

        <!-- Nút submit bằng SVG -->
        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2">
            <svg 
                class="h-5 w-5 text-gray-500 hover:text-primary-blue transition duration-200"
                xmlns="http://www.w3.org/2000/svg" 
                viewBox="0 0 24 24" 
                fill="none" 
                stroke="currentColor" 
                stroke-width="2" 
                stroke-linecap="round" 
                stroke-linejoin="round"
            >
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </button>
    </div>
</form>
