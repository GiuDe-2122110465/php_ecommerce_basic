<?php
function paging($TotalItems, $BasePath, $currentPage)
{
    $TotalPages = ceil($TotalItems / LIMIT);
    $currentPage = max(1, min($currentPage, $TotalPages));

    $paginationHtml = '<div class="mt-8 flex justify-center space-x-2">';

    // Previous + First
    if ($currentPage > 1) {
        $paginationHtml .= '<a href="'.$BasePath.'&page='.($currentPage - 1).'" 
                                class="px-4 py-2 text-gray-500 hover:text-primary-blue rounded-full">Trước</a>';
    } else {
        $paginationHtml .= '<span class="px-4 py-2 text-gray-400 rounded-full cursor-not-allowed">Trước</span>';
    }

    // Hiển thị trang
    $StartPage = max(1, $currentPage - 2);
    $EndPage = min($TotalPages, $currentPage + 2);

    for ($page = $StartPage; $page <= $EndPage; $page++) {

        if ($page == $currentPage) {
            $paginationHtml .= '<span class="px-4 py-2 bg-primary-blue text-white font-semibold rounded-full shadow-md">'.$page.'</span>';
        } else {
            $paginationHtml .= '<a href="'.$BasePath.'&page='.$page.'" 
                                class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-full">'.$page.'</a>';
        }
    }

    // Next + Last
    if ($currentPage < $TotalPages) {
        $paginationHtml .= '<a href="'.$BasePath.'&page='.($currentPage + 1).'"
                            class="px-4 py-2 text-gray-500 hover:text-primary-blue rounded-full">Sau</a>';
    } else {
        $paginationHtml .= '<span class="px-4 py-2 text-gray-400 rounded-full cursor-not-allowed">Sau</span>';
    }

    $paginationHtml .= '</div>';
    return $paginationHtml;
}
?>
