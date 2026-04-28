<?php  
require_once LIB_DIR.'database/users/model_user.php';
$message='';

if($_SERVER['REQUEST_METHOD']==='POST')
{
    try{
        $userModel=new UserModel();
        $userId=$userModel->addUser($_POST);

        $message = '
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Thành công!</strong>
            <span class="block sm:inline"> Đăng ký thành công! </span>
            <a href="'.BASE_URL.'user/login" class="underline font-semibold text-green-800 ml-2">Đăng nhập tại đây</a>
        </div>';
    }
    catch (Exception $e)
    {
        $message = '
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Lỗi!</strong>
            <span class="block sm:inline"> '.nl2br(htmlspecialchars($e->getMessage())).'</span>
        </div>';
    }
}
?>

<?php require_once __DIR__ . "/../../includes/header.php";
 ?>

<!-- FORM ĐĂNG KÝ -->
<section class="flex justify-center mt-20 mb-24">
    <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-md border-t-4 border-accent-orange">
    
        <h2 class="text-3xl font-bold text-center text-accent-orange mb-6">Tạo Tài Khoản</h2>
        <?php echo $message; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="font-semibold">username</label>
                <input type="text" name="username" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:ring-2 focus:ring-accent-orange">
            </div>

            <div>
                <label class="font-semibold">Họ tên</label>
                <input type="text" name="fullname" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:ring-2 focus:ring-accent-orange">
            </div>

            <div>
                <label class="font-semibold">Email</label>
                <input type="email" name="email" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:ring-2 focus:ring-accent-orange">
            </div>

            <div>
                <label class="font-semibold">Mật khẩu</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:ring-2 focus:ring-accent-orange">
            </div>

            <div>
                <label class="font-semibold">Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" required
                       class="w-full bg-gray-100 p-3 rounded-lg focus:ring-2 focus:ring-accent-orange">
            </div>

            <button type="submit"
                    class="w-full p-3 bg-accent-orange text-white font-bold rounded-lg hover:bg-primary-blue transition">
                Đăng Ký
            </button>

            <p class="text-center text-gray-600 text-sm">
                Đã có tài khoản?
                <a href="<?php echo BASE_URL?>user/login" class="text-accent-orange font-semibold hover:underline">
                    Đăng nhập
                </a>
            </p>
        </form>
    </div>
</section>

<?php require_once __DIR__.'./../../includes/footer.php' ?>
