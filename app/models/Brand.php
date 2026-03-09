<?php
class Brand extends Model {

    public function getAllBrand() {
        // Chi tiết đơn hàng
        $sql = 'SELECT * FROM brands;';
        return $this->fetchAll($sql, []);
    }

    public function getBrandByID($id) {
        $sql = "SELECT * FROM brands WHERE id = ?";
        return $this->fetchOne($sql, [$id]);
    }

    public function createBrand($ten_nhan_hang, $quoc_gia, $mo_ta, $hinh_anh) {
        $sql = "INSERT INTO brands 
                (ten_nhan_hang, quoc_gia, mo_ta, hinh_anh)
                VALUES 
                (:ten_nhan_hang, :quoc_gia, :mo_ta, :hinh_anh)";

        return $this->query($sql, [
            'ten_nhan_hang' => $ten_nhan_hang,
            'quoc_gia'      => $quoc_gia,
            'mo_ta'         => $mo_ta,
            'hinh_anh'      => $hinh_anh
        ]);
    }

    public function updateBrand($id, $ten_nhan_hang, $quoc_gia, $mo_ta, $hinh_anh) {
        $sql = "UPDATE brands SET
                    ten_nhan_hang = :ten_nhan_hang,
                    quoc_gia = :quoc_gia,
                    mo_ta = :mo_ta,
                    hinh_anh = :hinh_anh
                WHERE id = :id";

        return $this->query($sql, [
            'id'            => $id,
            'ten_nhan_hang' => $ten_nhan_hang,
            'quoc_gia'      => $quoc_gia,
            'mo_ta'         => $mo_ta,
            'hinh_anh'      => $hinh_anh
        ]);
    }

    public function updateBrandNoImage($id, $ten_nhan_hang, $quoc_gia, $mo_ta) {
        $sql = "UPDATE brands SET
                    ten_nhan_hang = :ten_nhan_hang,
                    quoc_gia = :quoc_gia,
                    mo_ta = :mo_ta
                WHERE id = :id";

        return $this->query($sql, [
            'id'            => $id,
            'ten_nhan_hang' => $ten_nhan_hang,
            'quoc_gia'      => $quoc_gia,
            'mo_ta'         => $mo_ta
        ]);
    }

    public function deleteBrand($id) {
        $sql = "DELETE FROM brands WHERE id = ?";
        return $this->query($sql, [$id]);
    }

}