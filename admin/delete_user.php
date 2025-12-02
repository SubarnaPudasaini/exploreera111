<?php
header('Content-Type: application/json');
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id <= 0) {
        echo json_encode(['success' => false, 'msg' => 'Invalid id']);
        exit;
    }
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    if ($ok) echo json_encode(['success' => true]);
    else echo json_encode(['success' => false, 'msg' => mysqli_error($conn)]);
    mysqli_stmt_close($stmt);
    exit;
}
echo json_encode(['success' => false, 'msg' => 'Only POST allowed']);
