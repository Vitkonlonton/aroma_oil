<?php
class Video extends Model {
    public function layAllVideos() {
        $sql = 'SELECT * FROM videos';
        return $this->fetchAll($sql);
    }

    public function layVideosTheoSlug($slug) {
        $sql = 'SELECT * FROM videos WHERE slug like :slug';
        return $this->fetchOne($sql, ['slug' => $slug]);
    }
}