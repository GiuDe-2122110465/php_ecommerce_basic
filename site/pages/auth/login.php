<?php 
require_once LIB_DIR.'database/users/model_user.php';
    $message='';
    if($_SERVER['REQUEST_METHOD']==='POST')
    {
        try
        {
            $userModel= new UserModel();
            $user=$userModel->loginUser($_POST);
            $_SESSION['user']=$user;
            if($user['user_type']==='admin')
            {
                header("location:".BASE_URL."admin");
            }
            else
            {
                header("location:".BASE_URL.'');
            }   
            exit;
        }
        catch (Exception $e) {
    $message = "<p style='color:red;'>" . nl2br(htmlspecialchars($e->getMessage())) . "</p>";
}

    }
?>
<?php require_once __DIR__ . "/../../includes/header.php";?>


<section class="flex justify-center mt-20 mb-24">
    <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-md border-t-4 border-primary-blue">

        <h2 class="text-3xl font-bold text-center text-primary-blue mb-6">Đăng Nhập</h2>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="font-semibold">username</label>
                <input type="text" name="username" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:ring-2 focus:ring-accent-orange">
            </div>

            <div>
                <label class="font-semibold">Mật khẩu</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-blue">
            </div>

            <button type="submit"
                    class="w-full p-3 bg-primary-blue text-white font-bold rounded-lg hover:bg-accent-orange transition">
                Đăng Nhập
            </button>

            <p class="text-center text-gray-600 text-sm">
                Chưa có tài khoản?
                <a href="register" class="text-primary-blue font-semibold hover:underline">
                    Đăng ký ngay
                </a>
            </p>
        </form>
    </div>
</section>

<?php require_once __DIR__ . "/../../includes/footer.php";?>

