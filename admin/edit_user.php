<?php
header('Content-Type: application/json');
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if ($id <= 0 || $name === '' || $email === '') {
        echo json_encode(['success' => false, 'msg' => 'Invalid data']);
        exit;
    }

    // basic sanitization (prepared statement recommended for production)
    $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
    $ok = mysqli_stmt_execute($stmt);
    if ($ok) {
        echo json_encode(['success' => true, 'msg' => 'Updated']);
    } else {
        echo json_encode(['success' => false, 'msg' => mysqli_error($conn)]);
    }
    mysqli_stmt_close($stmt);
    exit;
}
echo json_encode(['success' => false, 'msg' => 'Only POST allowed']);
