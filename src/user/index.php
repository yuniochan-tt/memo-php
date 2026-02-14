<?php
session_start();

//  ログイン済みなら /memo/ にリダイレクト
require '../common/auth.php';
if (isLogin()) {
    header('Location: ../memo/');
    exit;
}

//  getHeader() を使うために必要
include_once "../common/header.php";
?>
<!DOCTYPE html>
<html lang="ja">
<?php echo getHeader("ユーザー登録"); ?>
<body>
    <div class="d-flex align-items-center justify-content-center h-100" style="background-color: #e6f4ea;">
        <form method="post" action="./action/register.php">
            <div class="card rounded login-card-width shadow">
                <div class="card-body">

                    <!-- 🔔 エラー表示 -->
                    <?php if (isset($_SESSION['errors'])): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <div><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                        <?php unset($_SESSION['errors']); ?>
                    <?php endif; ?>

                    <!-- 🐘 アイコン -->
                    <div class="rounded-circle mx-auto border-gray border d-flex mt-3 icon-circle">
                        <img src="../public/images/animal_stand_zou.png" class="w-75 mx-auto p-2" alt="icon"/>
                    </div>

                    <!-- タイトル -->
                    <div class="d-flex justify-content-center text-center">
                        <div class="mt-3 h2 font-weight-bold">SimpleMemo</div>
                    </div>

                    <!-- 入力フォーム -->
                    <div class="row mt-3">
                        <div class="col-10 offset-1">
                            <label class="input-group w-100">
                                <span class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file-signature"></i></span>
                                </span>
                                <input type="text" name="user_name" class="form-control" placeholder="ユーザー名" autocomplete="off" maxlength="255" />
                            </label>
                            <label class="input-group w-100 mt-3">
                                <span class="input-group-prepend">
                                    <span class="input-group-text"><i class="far fa-envelope"></i></span>
                                </span>
                                <input type="text" name="user_email" class="form-control" placeholder="メールアドレス" autocomplete="off" maxlength="255" />
                            </label>
                            <label class="input-group w-100 mt-3">
                                <span class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                </span>
                                <input type="password" name="user_password" class="form-control" placeholder="パスワード" autocomplete="off" maxlength="255" />
                            </label>
                            <button type="submit" class="form-control btn btn-success mt-4">
                                登録する
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</body>
</html>
