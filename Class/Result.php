<?php
require_once 'Database.php';

class Result extends Database {
    private $table = 'results';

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

        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, exam_id, score) VALUES (?, ?, ?)");
        if (!$stmt) {
            return json_encode([
                'success' => false,
                'message' => 'Failed to prepare statement'
            ]);
        }

        $stmt->bind_param("iii", $user_id, $exam_id, $score);

        if ($stmt->execute()) {
            $insertId = $this->conn->insert_id;
            $stmt->close();
            return json_encode([
                'success' => true,
                'message' => 'Result saved successfully',
                'result_id' => $insertId
            ]);
        }

        $stmt->close();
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
        $result = $this->conn->query($sql);
        $rows = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }

        return json_encode([
            'success' => true,
            'results' => $rows
        ]);
    }
}
?>