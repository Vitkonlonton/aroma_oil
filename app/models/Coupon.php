<?php
class Coupon extends Model {
    public function getCouponByCode($code) {
        $sql = "SELECT * FROM coupon 
                WHERE code = :code AND is_active = 1 
                AND (expires_at IS NULL OR expires_at > NOW()) 
                LIMIT 1";
        return $this->fetchOne($sql, ['code' => $code]);
    }

    public function getAllCoupon() {
        return $this->fetchAll("SELECT * FROM coupon");
    }

    public function getCouponById($id) {
        return $this->fetchOne("SELECT * FROM coupon WHERE id = :id", ['id' => $id]);
    }

    public function themCoupon($code, $discount, $expires_at, $active) {
        $sql = "INSERT INTO coupon (code, discount_percent, expires_at, is_active)
                VALUES (:code, :discount_percent, :expires_at, :is_active)";
        return $this->query($sql, [
            'code' => $code,
            'discount_percent' => $discount,
            'expires_at' => $expires_at,
            'is_active' => $active
        ]);
    }

    public function updateCoupon($id, $code, $discount, $expires_at, $active) {
        $data['id'] = $id;
        $sql = "UPDATE coupon 
                SET code = :code, discount_percent = :discount_percent, expires_at = :expires_at, is_active = :is_active
                WHERE id = :id";
        return $this->query($sql, [
            'id' => $id,
            'code' => $code,
            'discount_percent' => $discount,
            'expires_at' => $expires_at,
            'is_active' => $active
        ]);
    }

    public function deleteCoupon($id) {
        return $this->query("DELETE FROM coupon WHERE id = :id", ['id' => $id]);
    }

}