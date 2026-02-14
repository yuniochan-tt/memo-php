<?php
require '../../common/auth.php';
require '../../common/database.php';

if (!isLogin()) {
    header('Location: ../login/');
    exit;
}

$user_id = getLoginUserId();
$database_handler = getDatabaseConnection();

try {
    $title = "新規メモ";
    $category = "General"; 

    if ($statement = $database_handler->prepare(
        "INSERT INTO memos (user_id, title, content, category)
         VALUES(:user_id, :title, null, :category)"
    )) {
        $statement->bindParam(":user_id", $user_id);
        $statement->bindParam(":title", $title);
        $statement->bindParam(":category", $category); 
        $statement->execute();
    }

    $_SESSION['select_memo'] = [
        'id'       => $database_handler->lastInsertId(),
        'title'    => $title,
        'content'  => '',
        'category' => $category, 
    ];

} catch (Throwable $e) {
    echo $e->getMessage();
    exit;
}

header('Location: ../../memo');
exit;
