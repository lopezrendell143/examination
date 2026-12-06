<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../Class/Upload.php';
$upload = new Upload();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $user_id = $_POST['user_id'] ?? 0;
    echo $upload->uploadimage($_FILES['image'], $user_id);
} else {
    echo json_encode(['success' => false, 'message' => 'No image file received']);
}
?>