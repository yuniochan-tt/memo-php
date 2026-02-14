<?php
session_start();
require '../common/auth.php';
require '../common/database.php';

if (!isLogin()) {
    header('Location: ../login/');
    exit;
}

$user_name = getLoginUserName();
$user_id   = getLoginUserId();

$memos = [];
$database_handler = getDatabaseConnection();

$keyword = $_GET['keyword'] ?? '';
$filter_category = $_GET['filter_category'] ?? '';

$sql = "SELECT id, title, content, updated_at, is_pinned, category
        FROM memos
        WHERE user_id = :user_id";

if (!empty($keyword)) {
    $sql .= " AND (title LIKE :kw OR content LIKE :kw)";
}

if (!empty($filter_category)) {
    $sql .= " AND category = :cat";
}

$sql .= " ORDER BY is_pinned DESC, updated_at DESC";

$statement = $database_handler->prepare($sql);
$statement->bindParam(':user_id', $user_id);

if (!empty($keyword)) {
    $kw = '%' . $keyword . '%';
    $statement->bindParam(':kw', $kw);
}

if (!empty($filter_category)) {
    $statement->bindParam(':cat', $filter_category);
}

$statement->execute();

while ($result = $statement->fetch(PDO::FETCH_ASSOC)) {
    $memos[] = $result;
}

$edit_id = "";
$edit_title = "";
$edit_content = "";
$edit_category = "General";

if (isset($_SESSION['select_memo'])) {
    $edit_memo    = $_SESSION['select_memo'];
    $edit_id      = $edit_memo['id'] ?? "";
    $edit_title   = $edit_memo['title'] ?? "";
    $edit_content = $edit_memo['content'] ?? "";
    $edit_category = $edit_memo['category'] ?? "General";
    unset($_SESSION['select_memo']);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メモ投稿</title>
    <link rel="stylesheet" href="../public/css/main.css">
    <?php
        include_once "../common/header.php";
        echo getHeader("メモ投稿");
    ?>
</head>
<body class="bg-white">
    <div class="h-100">
        <div class="row h-100 m-0 p-0">

            <!-- 左側：メモリスト -->
            <div class="col-4 h-100 m-0 p-0 border-left border-right border-gray">

                <div class="left-memo-menu px-3 pt-3">

                    
                    <form method="get" class="mb-3">

                        <input type="text"
                               name="keyword"
                               class="form-control mb-2"
                               placeholder="キーワードで検索..."
                               value="<?= htmlspecialchars($keyword) ?>">

                        <select name="filter_category" class="form-control">
                            <option value="">すべてのカテゴリ</option>
                            <option value="General" <?= ($filter_category == 'General') ? 'selected' : '' ?>>General</option>
                            <option value="Work" <?= ($filter_category == 'Work') ? 'selected' : '' ?>>Work</option>
                            <option value="Study" <?= ($filter_category == 'Study') ? 'selected' : '' ?>>Study</option>
                            <option value="Personal" <?= ($filter_category == 'Personal') ? 'selected' : '' ?>>Personal</option>
                        </select>

                        <button class="btn btn-primary btn-block mt-2">検索</button>
                    </form>

                    <div class="d-flex justify-content-between align-items-center">
                        <div><?= htmlspecialchars($user_name) ?>さん、こんにちは。</div>
                        <div>
                            <a href="./action/add.php" class="btn btn-success">
                                <i class="fas fa-plus"></i>
                            </a>
                            <a href="./action/logout.php" class="btn btn-dark">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="left-memo-title h3 pl-3 pt-3">メモリスト</div>

                <div class="left-memo-list list-group-flush p-0">
                    <?php foreach ($memos as $memo): ?>
                        <a href="./action/select.php?id=<?= $memo['id'] ?>"
                           class="list-group-item list-group-item-action <?= ($edit_id == $memo['id']) ? 'active' : '' ?>">

                            <div class="d-flex w-100 justify-content-between">

                                <h5 class="mb-1">
                                    <?php if ($memo['is_pinned'] == 1): ?>
                                        <i class="fas fa-thumbtack text-warning"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($memo['title']) ?>
                                </h5>

                                <small><?= htmlspecialchars($memo['updated_at']) ?></small>
                            </div>

                            <small class="text-muted"><?= htmlspecialchars($memo['category']) ?></small>

                            <p class="mb-1 text-truncate">
                                <?= nl2br(htmlspecialchars($memo['content'])) ?>
                            </p>

                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 右側：メモ編集 -->
            <div class="col-8 h-100 memo-editor">
                <?php if ($edit_id !== ""): ?>
                    <form class="w-100 h-100" method="post">

                        <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit_id) ?>" />

                        <div id="memo-menu" class="mt-3">

                            <button type="submit" class="btn btn-warning" formaction="./action/pin.php">
                                <i class="fas fa-thumbtack"></i>
                            </button>

                            <button type="submit" class="btn btn-danger" formaction="./action/delete.php">
                                <i class="fas fa-trash-alt"></i>
                            </button>

                            <button type="submit" class="btn btn-success" formaction="./action/update.php">
                                <i class="fas fa-save"></i>
                            </button>
                        </div>

                        <select name="edit_category" class="form-control mt-3">
                            <option value="General" <?= ($edit_category == 'General') ? 'selected' : '' ?>>General</option>
                            <option value="Work" <?= ($edit_category == 'Work') ? 'selected' : '' ?>>Work</option>
                            <option value="Study" <?= ($edit_category == 'Study') ? 'selected' : '' ?>>Study</option>
                            <option value="Personal" <?= ($edit_category == 'Personal') ? 'selected' : '' ?>>Personal</option>
                        </select>

                        <input type="text"
                               id="memo-title"
                               name="edit_title"
                               class="form-control mt-3"
                               placeholder="タイトルを入力する..."
                               value="<?= htmlspecialchars($edit_title) ?>" />

                        <textarea id="memo-content"
                                  name="edit_content"
                                  class="form-control mt-2"
                                  rows="15"
                                  placeholder="内容を入力する..."><?= htmlspecialchars($edit_content) ?></textarea>

                    </form>

                <?php else: ?>
                    <div class="mt-3 alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        メモを新規作成するか選択してください。
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</body>
</html>
