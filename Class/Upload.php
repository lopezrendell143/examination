<?php
require_once 'Database.php';

class Upload extends Database {
    public function uploadimage($file, $user_id = 0) {
        $target_dir = "../Resources/Images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $name = date("YmdHis");
        $filetype = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($filetype, $allowed)) {
            return json_encode(['success' => false, 'message' => 'Invalid file type']);
        }

        $filename = $name . "." . $filetype;
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $user_id = intval($user_id);
            if ($user_id > 0) {
                $stmt = $this->conn->prepare("UPDATE users SET profile_pic = ? WHERE user_id = ?");
                $stmt->bind_param("si", $filename, $user_id);
                $stmt->execute();
                $stmt->close();
            }

            return json_encode([
                'success' => true,
                'message' => 'Image Uploaded',
                'file_name' => $filename,
                'link' => 'https://examination-zsj1.onrender.com/Resources/Images/' . $filename
            ]);
        } else {
            return json_encode([
                'success' => false,
                'message' => 'Image not Uploaded'
            ]);
        }
    }
}
?>

