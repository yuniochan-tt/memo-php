<?php
require '../../common/auth.php';
require '../../common/database.php';

if (!isLogin()) {
    header('Location: ../login/');
    exit;
}

// フォームから送信された値を取得
$edit_id      = $_POST['edit_id'];
$edit_title   = $_POST['edit_title'];
$edit_content = $_POST['edit_content'];
$category     = $_POST['edit_category'];

$user_id = getLoginUserId();
$database_handler = getDatabaseConnection();

try {
    // 1. データ更新処理
    if ($statement = $database_handler->prepare(
        "UPDATE memos
            SET title = :title,
                content = :content,
                category = :category,
                updated_at = NOW()
            WHERE id = :id AND user_id = :user_id"
    )) {
        $statement->bindParam(":title", $edit_title);
        $statement->bindParam(":content", $edit_content);
        $statement->bindParam(":category", $category);
        $statement->bindParam(":id", $edit_id);
        $statement->bindParam(":user_id", $user_id);
        $statement->execute();
    }

    // 2. 更新後データを取得してセッションに保持
    if ($statement = $database_handler->prepare(
        "SELECT id, title, content, category 
         FROM memos 
         WHERE id = :id AND user_id = :user_id"
    )) {
        $statement->bindParam(":id", $edit_id);
        $statement->bindParam(":user_id", $user_id);
        $statement->execute();

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        $_SESSION['select_memo'] = [
            'id'       => $result['id'],
            'title'    => $result['title'],
            'content'  => $result['content'],
            'category' => $result['category'],
        ];
    }

} catch (Throwable $e) {
    echo $e->getMessage();
    exit;
}

// 更新後にメモ画面へ戻る
header('Location: ../../memo');
exit;
