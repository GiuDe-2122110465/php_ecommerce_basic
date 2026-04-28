<body class="flex flex-col min-h-screen">

<?php require_once INCLUDES_DIR.'header.php'; ?>
    <!-- NỘI DUNG CHÍNH (Gồm Danh mục và Sản phẩm) -->
    <main class="main-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            
            <?php if(!isset($showSidebar) || $showSidebar): ?>
                <?php require_once INCLUDES_DIR.'sidebar.php' ?>
            <?php endif; ?>
            <!-- MAIN - CONTENT -->


            <?php echo $content; ?>

            <!-- MAIN - CONTENT -->
        </div>
    </main>

    <!-- FOOTER -->
<?php require_once  INCLUDES_DIR.'footer.php'; ?>
    </body>