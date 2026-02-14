<?php
session_start();
require '../../common/auth.php';
require '../../common/database.php';

if (!isLogin()) {
    header('Location: ../../login/');
    exit;
}

$memo_id = $_POST['edit_id'] ?? null;
$user_id = getLoginUserId();

if (!$memo_id) {
    header('Location: ../');
    exit;
}

$db = getDatabaseConnection();

// Lấy trạng thái hiện tại
$stmt = $db->prepare("SELECT is_pinned FROM memos WHERE id = :id AND user_id = :user_id");
$stmt->bindParam(':id', $memo_id);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$current = $stmt->fetchColumn();

// Đảo trạng thái
$new_status = ($current == 1) ? 0 : 1;

$update = $db->prepare("UPDATE memos SET is_pinned = :p WHERE id = :id AND user_id = :user_id");
$update->bindParam(':p', $new_status);
$update->bindParam(':id', $memo_id);
$update->bindParam(':user_id', $user_id);
$update->execute();

header('Location: ../');
exit;
