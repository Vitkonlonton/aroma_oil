<?php
class Feedback extends Model {
    public function themFeedback($userId, $fullname, $email, $phone, $content) {
        $sql = 'INSERT INTO feedback (id_user, fullname, email, phone, content)
                VALUES (:id_user, :fullname, :email, :phone, :content)';

        return $this->query($sql, [
            'fullname' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'content' => $content,
            'id_user' => $userId
        ]);
    }

    public function getAllFeedback() {
        $sql = 'SELECT * FROM feedback ORDER BY created_at DESC';
        return $this->fetchAll($sql);
    }

    public function getFeedbackTheoUserId($userId) {
        $sql = 'SELECT * FROM feedback WHERE id_user = :id_user ORDER BY created_at DESC';
        $params = [':id_user' => $userId];
        return $this->fetchAll($sql, $params);
    }

    public function updateStatusFeedback($id) {
        $sql = 'UPDATE feedback SET status = 1 WHERE id = :id';
        return $this->query($sql, ['id' => $id]);
    }
}