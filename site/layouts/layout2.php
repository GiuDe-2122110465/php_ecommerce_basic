 

<body class="flex flex-col min-h-screen">


<?php require_once INCLUDES_DIR.'header.php'; ?>

<!-- MAIN WRAPPER -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

        <!-- MAIN CONTENT (Load từ page con) -->
        <section class="md:col-span-12">
            <?php echo $content; ?>
        </section>

    </div>
</main>

<!-- FOOTER -->
<?php require_once INCLUDES_DIR.'footer.php'; ?>
</body>