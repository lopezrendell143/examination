<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../Class/Result.php';
$result = new Result();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $op = $_POST['op'] ?? 'add';

    if ($op == 'add') {
        $user_id = $_POST['user_id'] ?? 0;
        $exam_id = $_POST['exam_id'] ?? 0;
        $score = $_POST['score'] ?? 0;
        echo $result->addResult($user_id, $exam_id, $score);
    }
} else if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $op = $_GET['op'] ?? 'get_all';

    if ($op == 'get_all') {
        echo $result->getAllResults();
    }
}
?>