<?php
class Category extends Model {
    public function layDMSP() {
        $sql = 'SELECT * FROM categorys_product';
        return $this->fetchAll($sql);
    }

    public function layTenDM($slug) {
        $sql = 'SELECT name FROM categorys_product WHERE slug like :slug';
        return $this->fetchOne($sql, ['slug' => $slug]);
    }

    public function layIdDMTheoTen($name) {
        $sql = 'SELECT id FROM categorys_product WHERE name = :name';
        return $this->fetchOne($sql, ['name' => $name]);
    }
}