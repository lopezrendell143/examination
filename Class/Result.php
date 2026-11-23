<?php
require_once 'Database.php';

class Result {
    private $conn;
    private $table = 'results';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function addResult($user_id, $exam_id, $score) {
        $user_id = intval($user_id);
        $exam_id = intval($exam_id);
        $score = intval($score);

        if ($user_id <= 0 || $exam_id <= 0) {
            return json_encode([
                'success' => false,
                'message' => 'Missing user_id or exam_id'
            ]);
        }

        $sql = "INSERT INTO {$this->table} (user_id, exam_id, score) VALUES (:user_id, :exam_id, :score)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':exam_id', $exam_id, PDO::PARAM_INT);
        $stmt->bindParam(':score', $score, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return json_encode([
                'success' => true,
                'message' => 'Result saved successfully',
                'result_id' => $this->conn->lastInsertId()
            ]);
        }

        return json_encode([
            'success' => false,
            'message' => 'Failed to save result'
        ]);
    }

    public function getAllResults() {
        $sql = "SELECT r.result_id, r.user_id, r.exam_id, r.score, r.submitted_at,
                       u.name AS student_name, e.title AS exam_title
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.user_id
                LEFT JOIN exams e ON r.exam_id = e.exam_id
                ORDER BY r.submitted_at DESC, r.result_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return json_encode([
            'success' => true,
            'results' => $rows
        ]);
    }
}
?>