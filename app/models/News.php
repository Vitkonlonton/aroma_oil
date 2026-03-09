<?php
class News extends Model {
    public function getNewsLatest() {
        $sql = "SELECT * 
                FROM news 
                WHERE status = 1
                ORDER BY created_at DESC
                LIMIT 3";
        return $this->fetchAll($sql);
    }

    public function getAllNews() {
        $sql = "SELECT * 
                FROM news
                ORDER BY created_at DESC";
        return $this->fetchAll($sql);
    }

    public function getNewsById($id) {
        $sql = "SELECT *
                FROM news
                WHERE id = ?
                AND status = 1
                LIMIT 1";

        return $this->fetchOne($sql, [$id]);
    }

    public function getRelatedNews($category_id, $current_id, $limit = 3) {
        $limit = (int)$limit;

        $sql = "SELECT *
                FROM news
                WHERE category_id = :category_id
                AND id != :current_id
                AND status = 1
                ORDER BY created_at DESC
                LIMIT $limit";

        return $this->fetchAll($sql, [
            'category_id' => $category_id,
            'current_id' => $current_id
        ]);
    }

}